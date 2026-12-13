<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\PaymentSandboxService;
use App\Services\TrackingService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with(['shop', 'items'])->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {
        abort_unless(
            $order->user_id === $request->user()->id
            || $order->shop->user_id === $request->user()->id
            || $request->user()->isAdmin(),
            403,
            'Akses ditolak.'
        );

        $order->load(['shop', 'items', 'histories']);
        $tracking = app(TrackingService::class);

        return view('orders.show', [
            'order' => $order,
            'events' => $tracking->events($order),
            'deliveryEstimate' => $tracking->estimateDelivery($order),
            'isSeller' => $order->shop->user_id === $request->user()->id,
            'isOwner' => $order->user_id === $request->user()->id,
        ]);
    }

    public function pay(Request $request, Order $order, PaymentSandboxService $payment)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status !== 'pending') {
            return back()->withErrors(['order' => 'Pesanan ini belum menunggu pembayaran.']);
        }

        $result = $payment->charge($order->total, $order->code, $request->boolean('gagal'));

        if ($result['status'] !== 'settlement') {
            return back()->withErrors(['payment' => $result['message'] ?? 'Pembayaran gagal.']);
        }

        $order->update([
            'payment_status' => 'paid',
            'status' => 'processing',
            'payment_ref' => $result['transaction_id'],
            'paid_at' => now(),
        ]);

        $order->histories()->create([
            'from_status' => 'pending',
            'to_status' => 'processing',
            'note' => 'Pembayaran diterima: '.$result['transaction_id'],
        ]);

        return redirect()->route('orders.show', $order)->with('success', 'Pembayaran berhasil. Pesanan sedang diproses.');
    }

    public function complete(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status !== 'shipped') {
            return back()->withErrors(['order' => 'Pesanan harus sudah dikirim untuk diselesaikan.']);
        }

        $order->markCompleted();

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan ditandai selesai. Terima kasih!');
    }

    public function cancel(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if (! $order->isCancellable()) {
            return back()->withErrors(['order' => 'Pesanan hanya bisa dibatalkan sebelum diproses.']);
        }

        $order->update(['status' => 'cancelled']);
        $order->histories()->create([
            'from_status' => 'pending',
            'to_status' => 'cancelled',
            'note' => 'Dibatalkan pembeli',
        ]);

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan dibatalkan.');
    }
}
