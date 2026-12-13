<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SellerDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $shop = $user->shop;

        if (! $shop) {
            return redirect()->route('seller.products.index')->withErrors(['shop' => 'Toko belum dibuat.']);
        }

        $revenue = Order::where('shop_id', $shop->id)
            ->whereIn('status', ['processing', 'shipped', 'completed'])
            ->sum('total');

        $ordersByStatus = Order::where('shop_id', $shop->id)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $topProducts = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.shop_id', $shop->id)
            ->whereNotIn('orders.status', ['pending', 'cancelled'])
            ->select('order_items.product_name', DB::raw('sum(order_items.quantity) as qty'), DB::raw('sum(order_items.subtotal) as revenue'))
            ->groupBy('order_items.product_name')
            ->orderByDesc('qty')
            ->take(5)
            ->get();

        $recentOrders = Order::where('shop_id', $shop->id)->with('user')->latest()->take(5)->get();
        $lowStock = $shop->products()->where('stock', '<=', 5)->orderBy('stock')->get();

        return view('seller.dashboard', [
            'shop' => $shop,
            'productCount' => $shop->products()->count(),
            'lowStockCount' => $lowStock->count(),
            'revenue' => $revenue,
            'ordersByStatus' => $ordersByStatus,
            'topProducts' => $topProducts,
            'recentOrders' => $recentOrders,
            'lowStock' => $lowStock,
        ]);
    }
}
