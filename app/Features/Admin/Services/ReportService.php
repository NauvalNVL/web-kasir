<?php

namespace App\Features\Admin\Services;

use App\Models\Menu;
use App\Features\Sales\Models\Order;
use App\Features\Sales\Models\OrderItem;
use App\Features\Sales\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function getReportData(Request $request): array
    {
        $filter = $request->get('filter', 'day');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = Order::query()->whereIn('status', ['paid', 'completed']);

        switch ($filter) {
            case 'week':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                break;
            case 'custom':
                if ($startDate && $endDate) {
                    $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                }
                break;
            default:
                $query->whereDate('created_at', today());
                break;
        }

        $orders = $query->get();
        $orderIds = $orders->pluck('id')->all();

        $totalSales = $orders->sum('grand_total');
        $totalOrders = $orders->count();
        $totalItems = OrderItem::whereIn('order_id', $orderIds)->sum('quantity');

        $paymentMethods = Payment::whereIn('order_id', $orderIds)
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount_paid) as total'))
            ->groupBy('payment_method')
            ->get()
            ->map(function ($item) {
                $labels = [
                    'cash' => 'Tunai',
                    'qris' => 'QRIS',
                    'debit' => 'Debit',
                    'transfer' => 'Transfer',
                ];
                $item->method_label = $labels[$item->payment_method] ?? ucfirst($item->payment_method);
                return $item;
            });

        $bestSelling = OrderItem::select('menu_id', DB::raw('SUM(quantity) as total_quantity'))
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->select('order_items.menu_id', 'menus.name as menu_name', DB::raw('SUM(order_items.quantity) as total_quantity'))
            ->whereIn('order_id', $orderIds)
            ->groupBy('order_items.menu_id', 'menus.name')
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get();

        return compact(
            'filter',
            'startDate',
            'endDate',
            'totalSales',
            'totalOrders',
            'totalItems',
            'paymentMethods',
            'bestSelling'
        );
    }
}
