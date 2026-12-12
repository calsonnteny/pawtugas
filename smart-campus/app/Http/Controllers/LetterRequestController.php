<?php
namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\LetterRequest;
use App\Models\User;
use App\Services\PaymentSandboxService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class LetterRequestController extends Controller
{
    private function scoped()
    {
        $u = auth()->user();
        return LetterRequest::with(['user', 'dosen'])
            ->when($u->isMahasiswa(), fn ($q) => $q->where('user_id', $u->id))
            ->when($u->isDosen(), fn ($q) => $q->where('dosen_id', $u->id));
    }

    public function index(Request $r)
    {
        $letters = $this->scoped()->filter($r->only('q', 'status', 'type'))->latest()->paginate(10)->withQueryString();
        return view('letters.index', compact('letters'));
    }

    public function create()
    {
        $dosens = User::where('role', 'dosen')->orderBy('name')->get();
        return view('letters.create', compact('dosens'));
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'type' => 'required|in:'.implode(',', array_keys(LetterRequest::TYPES)),
            'purpose' => 'required|string|max:1000',
            'dosen_id' => 'nullable|required_if:type,surat_rekomendasi|exists:users,id',
        ]);
        if ($d['type'] !== 'surat_rekomendasi') $d['dosen_id'] = null;

        $letter = LetterRequest::create($d + [
            'user_id' => auth()->id(),
            'fee' => config("campus.fees.{$d['type']}", 0),
        ]);

        $url = route('letters.show', $letter);
        $targets = $letter->dosen_id ? [$letter->dosen_id] : [];
        $targets = array_merge($targets, User::where('role', 'admin')->pluck('id')->all());
        foreach ($targets as $id) {
            AppNotification::send($id, 'Pengajuan baru', auth()->user()->name.' mengajukan '.$letter->typeLabel(), $url);
        }
        return redirect($url)->with('ok', 'Pengajuan berhasil dikirim.');
    }

    public function show(LetterRequest $letter)
    {
        $this->authorizeView($letter);
        return view('letters.show', compact('letter'));
    }

    public function updateStatus(Request $r, LetterRequest $letter)
    {
        $this->authorizeView($letter);
        $u = auth()->user();
        abort_if($u->isMahasiswa(), 403);

        $d = $r->validate([
            'status' => 'required|in:diproses,disetujui,ditolak',
            'admin_note' => 'nullable|string|max:500',
        ]);
        abort_if($u->isDosen() && $d['status'] === 'disetujui' && $letter->type !== 'surat_rekomendasi', 403);

        if ($d['status'] === 'disetujui' && !$letter->reference_no) {
            $d['reference_no'] = sprintf('%03d/KMP/%s/%d', $letter->id, now()->format('m'), now()->year);
        }
        $letter->update($d);

        AppNotification::send($letter->user_id, 'Status pengajuan: '.$letter->statusLabel(),
            $letter->typeLabel().' kini berstatus '.$letter->statusLabel().'.', route('letters.show', $letter));
        try {
            Mail::raw("Halo {$letter->user->name},\n{$letter->typeLabel()} Anda kini berstatus {$letter->statusLabel()}.\nCatatan: ".($letter->admin_note ?: '-'),
                fn ($m) => $m->to($letter->user->email)->subject('Update Pengajuan Surat'));
        } catch (\Throwable $e) { /* MAIL_MAILER=log secara default */ }

        return back()->with('ok', 'Status diperbarui.');
    }

    public function pay(LetterRequest $letter, PaymentSandboxService $gateway)
    {
        abort_unless($letter->user_id === auth()->id() && $letter->needsPayment(), 403);
        $res = $gateway->charge($letter->fee, 'LTR-'.$letter->id);
        if ($res['status'] === 'settlement') {
            $letter->update(['paid_at' => now(), 'payment_ref' => $res['transaction_id']]);
        }
        return back()->with('ok', 'Pembayaran sandbox berhasil: '.$res['transaction_id']);
    }

    private function authorizeView(LetterRequest $l): void
    {
        $u = auth()->user();
        abort_unless($u->isAdmin() || $l->user_id === $u->id || $l->dosen_id === $u->id, 403);
    }
}
