<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $summary = [
            'tailoring_active' => DB::table('tailoring_orders')
                ->whereNotIn('status', ['Selesai', 'Dibatalkan', 'delivered', 'cancelled'])
                ->count(),
            'orders_today' => DB::table('orders')
                ->whereDate('order_date', today())
                ->count(),
            'fashion_products' => DB::table('products')
                ->where('catalog_type', 'fashion')
                ->where('is_published', 1)
                ->count(),
            'book_products' => DB::table('products')
                ->where('catalog_type', 'book')
                ->where('is_published', 1)
                ->count(),
        ];

        $latestOrders = DB::table('orders')
            ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
            ->select('orders.*', 'customers.name as customer_name')
            ->orderByDesc('orders.order_date')
            ->limit(6)
            ->get();

        $latestTailoring = DB::table('tailoring_orders')
            ->join('customers', 'customers.id', '=', 'tailoring_orders.customer_id')
            ->select('tailoring_orders.*', 'customers.name as customer_name')
            ->orderByDesc('tailoring_orders.created_at')
            ->limit(6)
            ->get();

        return view('dashboard', compact('summary', 'latestOrders', 'latestTailoring'));
    }
}
