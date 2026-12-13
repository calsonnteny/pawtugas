<?php

namespace App\Services;

use App\Models\Order;

class TrackingService
{
    public function currentStatus(Order $order): string
    {
        return Order::STATUSES[$order->status] ?? $order->status;
    }

    public function events(Order $order): array
    {
        $events = [[
            'status' => 'Pesanan dibuat',
            'description' => 'Pesanan masuk ke '.$order->shop->name,
            'at' => $order->created_at,
        ]];

        if ($order->paid_at) {
            $events[] = [
                'status' => 'Pembayaran diterima',
                'description' => 'Pembayaran sebesar Rp '.number_format($order->total, 0, ',', '.'),
                'at' => $order->paid_at,
            ];
        }

        if ($order->shipped_at) {
            $events[] = [
                'status' => 'Dikirim ke kurir',
                'description' => 'Resi '.($order->tracking_number ?? '-').' melalui '.$order->carrier.' '.$order->service,
                'at' => $order->shipped_at,
            ];
            $events[] = [
                'status' => 'Dalam perjalanan',
                'description' => 'Paket menuju alamat penerima',
                'at' => $order->shipped_at->copy()->addDay(),
            ];
        }

        if ($order->completed_at) {
            $events[] = [
                'status' => 'Pesanan diterima',
                'description' => 'Pesanan selesai',
                'at' => $order->completed_at,
            ];
        }

        return $events;
    }

    public function estimateDelivery(Order $order): ?string
    {
        if (! $order->shipped_at) {
            return null;
        }

        $days = $order->carrier === 'Simulasi' ? 3 : 2;

        return $order->shipped_at->copy()->addDays($days)->format('d M Y');
    }
}
