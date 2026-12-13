<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Simulasi API pembayaran (sandbox). Kontrak sama seperti gateway nyata (mis. Midtrans Snap sandbox):
 * charge() mengembalikan status + referensi transaksi. Ganti isi method ini dengan Http::post(...) ke sandbox.
 */
class PaymentSandboxService
{
    public function charge(int $amount, string $orderId, bool $simulateFailure = false): array
    {
        if ($simulateFailure) {
            return [
                'status' => 'failed',
                'message' => 'Transaksi dibatalkan pembayaran (simulasi).',
                'order_id' => $orderId,
                'gross_amount' => $amount,
            ];
        }

        return [
            'status' => 'settlement',
            'transaction_id' => 'SBX-'.strtoupper(Str::random(10)),
            'order_id' => $orderId,
            'gross_amount' => $amount,
        ];
    }
}
