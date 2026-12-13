<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $revenue = Order::whereIn('status', ['processing', 'shipped', 'completed'])->sum('total');

        $ordersByStatus = Order::select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status');
        $usersByRole = User::select('role', DB::raw('count(*) as total'))->groupBy('role')->pluck('total', 'role');

        $topProducts = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotIn('orders.status', ['pending', 'cancelled'])
            ->select('order_items.product_name', DB::raw('sum(order_items.quantity) as qty'), DB::raw('sum(order_items.subtotal) as revenue'))
            ->groupBy('order_items.product_name')
            ->orderByDesc('qty')
            ->take(5)
            ->get();

        $recentOrders = Order::with(['user', 'shop'])->latest()->take(8)->get();
        $lowStock = Product::where('stock', '<=', 5)->orderBy('stock')->take(10)->get();

        return view('admin.dashboard', [
            'orderCount' => Order::count(),
            'productCount' => Product::count(),
            'userCount' => User::count(),
            'revenue' => $revenue,
            'ordersByStatus' => $ordersByStatus,
            'usersByRole' => $usersByRole,
            'topProducts' => $topProducts,
            'recentOrders' => $recentOrders,
            'lowStock' => $lowStock,
        ]);
    }
}
