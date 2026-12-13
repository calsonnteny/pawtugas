<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $orders = Order::with(['user', 'shop', 'items'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders', 'status'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,completed,cancelled'],
            'carrier' => ['nullable', 'string', 'max:80'],
            'service' => ['nullable', 'string', 'max:80'],
            'tracking_number' => ['nullable', 'string', 'max:80'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $oldStatus = $order->status;

        $updates = [
            'status' => $data['status'],
            'carrier' => $data['carrier'] ?? $order->carrier,
            'service' => $data['service'] ?? $order->service,
            'tracking_number' => $data['tracking_number'] ?? $order->tracking_number,
        ];

        if ($data['status'] === 'shipped' && blank($updates['tracking_number'])) {
            $updates['tracking_number'] = 'RESI-'.strtoupper(\Illuminate\Support\Str::random(12));
        }

        if ($data['status'] === 'completed') {
            $updates['completed_at'] = now();
        }

        $order->update($updates);

        $order->histories()->create([
            'from_status' => $oldStatus,
            'to_status' => $data['status'],
            'note' => $data['note'] ?? 'Diubah oleh admin',
        ]);

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
