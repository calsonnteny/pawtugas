<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\TrackingService;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function show(Request $request)
    {
        $resi = trim((string) $request->query('resi'));

        if ($resi === '') {
            return view('tracking.form');
        }

        $order = Order::with(['shop', 'items'])->where('tracking_number', $resi)->first();

        if (! $order) {
            abort(404, 'Resi tidak ditemukan.');
        }

        $tracking = app(TrackingService::class);

        return view('tracking.show', [
            'order' => $order,
            'events' => $tracking->events($order),
            'deliveryEstimate' => $tracking->estimateDelivery($order),
        ]);
    }
}
