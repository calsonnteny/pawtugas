<?php
namespace App\Http\Controllers;

use App\Models\LetterRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $u = auth()->user();
        $base = LetterRequest::query();
        if ($u->isMahasiswa()) $base->where('user_id', $u->id);
        if ($u->isDosen()) $base->where('dosen_id', $u->id);

        $stats = ['total' => (clone $base)->count()];
        foreach (array_keys(LetterRequest::STATUSES) as $s) $stats[$s] = (clone $base)->where('status', $s)->count();

        $perType = (clone $base)->selectRaw('type, count(*) as c')->groupBy('type')->pluck('c', 'type');
        $latest = (clone $base)->with('user')->latest()->take(5)->get();
        $extra = $u->isAdmin() ? [
            'users' => \App\Models\User::selectRaw('role, count(*) c')->groupBy('role')->pluck('c', 'role'),
            'revenue' => LetterRequest::whereNotNull('paid_at')->sum('fee'),
        ] : [];

        return view('dashboard', compact('stats', 'perType', 'latest', 'extra'));
    }
}
