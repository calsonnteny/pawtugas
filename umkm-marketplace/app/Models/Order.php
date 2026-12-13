<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUSES = [
        'pending' => 'Menunggu pembayaran',
        'processing' => 'Sedang diproses',
        'shipped' => 'Sudah dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public const PAYMENT_STATUSES = [
        'unpaid' => 'Belum bayar',
        'paid' => 'Lunas',
        'refunded' => 'Dikembalikan',
    ];

    protected $fillable = [
        'user_id', 'shop_id', 'code', 'status', 'payment_status',
        'subtotal', 'shipping_cost', 'total', 'recipient_name', 'phone',
        'address', 'city', 'postal_code', 'notes', 'carrier', 'service',
        'tracking_number', 'payment_ref', 'paid_at', 'shipped_at', 'completed_at',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'shipping_cost' => 'integer',
        'total' => 'integer',
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function histories()
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isCancellable(): bool
    {
        return $this->status === 'pending';
    }

    public function markShipped(string $carrier, string $service, ?string $resi = null): void
    {
        $this->forceFill([
            'status' => 'shipped',
            'carrier' => $carrier,
            'service' => $service,
            'tracking_number' => $resi ?? $this->tracking_number,
            'shipped_at' => $this->shipped_at ?? now(),
        ])->save();

        $this->histories()->create([
            'from_status' => 'processing',
            'to_status' => 'shipped',
            'note' => 'Dikirim ke '.$carrier.' ('.$service.')',
        ]);
    }

    public function markCompleted(): void
    {
        if ($this->status === 'completed') {
            return;
        }

        $previousStatus = $this->status;

        $this->forceFill(['status' => 'completed', 'completed_at' => now()])->save();
        $this->histories()->create([
            'from_status' => $previousStatus,
            'to_status' => 'completed',
            'note' => 'Pembeli menyelesaikan pesanan',
        ]);
    }

    public static function generateCode(): string
    {
        do {
            $code = 'ORD-'.date('ym').'-'.strtoupper(Str::random(6));
        } while (self::where('code', $code)->exists());

        return $code;
    }
}
