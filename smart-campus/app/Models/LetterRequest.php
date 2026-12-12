<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LetterRequest extends Model
{
    public const TYPES = [
        'surat_aktif_kuliah' => 'Surat Aktif Kuliah',
        'surat_keterangan'   => 'Surat Keterangan',
        'surat_rekomendasi'  => 'Surat Rekomendasi (Dosen)',
        'legalisir'          => 'Legalisir Dokumen',
    ];
    public const STATUSES = [
        'diajukan'  => 'Diajukan',
        'diproses'  => 'Diproses',
        'disetujui' => 'Disetujui',
        'ditolak'   => 'Ditolak',
    ];

    protected $fillable = ['user_id', 'dosen_id', 'type', 'purpose', 'status', 'admin_note', 'reference_no', 'fee', 'paid_at', 'payment_ref'];
    protected $casts = ['paid_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function dosen() { return $this->belongsTo(User::class, 'dosen_id'); }
    public function typeLabel(): string { return self::TYPES[$this->type] ?? $this->type; }
    public function statusLabel(): string { return self::STATUSES[$this->status] ?? $this->status; }
    public function needsPayment(): bool { return $this->fee > 0 && !$this->paid_at; }

    public function scopeFilter($q, array $f)
    {
        return $q
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['type'] ?? null, fn ($q, $v) => $q->where('type', $v))
            ->when($f['q'] ?? null, fn ($q, $v) => $q->where(function ($q) use ($v) {
                $q->where('purpose', 'like', "%$v%")
                  ->orWhere('reference_no', 'like', "%$v%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$v%")->orWhere('nim_nip', 'like', "%$v%"));
            }));
    }
}
