<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class SellerOrderController extends Controller
{
    public function ship(Request $request, Order $order)
    {
        $user = $request->user();

        abort_unless($order->shop->user_id === $user->id, 403);
        abort_unless($order->status === 'processing', 422, 'Pesanan harus berstatus proses untuk dikirim.');

        $data = $request->validate([
            'carrier' => ['required', 'string', 'max:80'],
            'service' => ['required', 'string', 'max:80'],
            'tracking_number' => ['nullable', 'string', 'max:80'],
        ]);

        $order->markShipped(
            $data['carrier'],
            $data['service'],
            $data['tracking_number'] ?? null,
        );

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan ditandai sudah terkirim.');
    }
}
