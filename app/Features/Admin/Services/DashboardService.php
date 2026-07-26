<?php

namespace App\Features\Admin\Services;

use App\Models\Menu;
use App\Features\Sales\Models\Order;
use App\Features\Sales\Models\OrderItem;
use App\Features\Sales\Models\Payment;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getStats(): array
    {
        return [
            'totalMenus' => Menu::count(),
            'todayTransactions' => Order::whereDate('created_at', today())
                ->whereIn('status', ['paid', 'completed'])
                ->count(),
            'todayRevenue' => Order::whereDate('created_at', today())
                ->whereIn('status', ['paid', 'completed'])
                ->sum('grand_total'),
            'monthRevenue' => Order::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->whereIn('status', ['paid', 'completed'])
                ->sum('grand_total'),
            'topMenu' => OrderItem::select('menu_id', DB::raw('SUM(quantity) as total_quantity'))
                ->join('menus', 'order_items.menu_id', '=', 'menus.id')
                ->select('order_items.menu_id', 'menus.name as menu_name', DB::raw('SUM(order_items.quantity) as total_quantity'))
                ->groupBy('order_items.menu_id', 'menus.name')
                ->orderByDesc('total_quantity')
                ->first(),
            'topPaymentMethod' => Payment::select('payment_method', DB::raw('COUNT(*) as total'))
                ->groupBy('payment_method')
                ->orderByDesc('total')
                ->first(),
            'paymentMethodStats' => Payment::select('payment_method', DB::raw('COUNT(*) as total'))
                ->groupBy('payment_method')
                ->get(),
            'monthlyRevenue' => Order::select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('SUM(grand_total) as revenue')
                )
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->whereIn('status', ['paid', 'completed'])
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'bestSellingMenus' => OrderItem::select('menu_id', DB::raw('SUM(quantity) as total_quantity'))
                ->join('menus', 'order_items.menu_id', '=', 'menus.id')
                ->select('order_items.menu_id', 'menus.name as menu_name', DB::raw('SUM(order_items.quantity) as total_quantity'))
                ->groupBy('order_items.menu_id', 'menus.name')
                ->orderByDesc('total_quantity')
                ->limit(5)
                ->get(),
        ];
    }
}
