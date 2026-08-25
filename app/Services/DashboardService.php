<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * B16-Step 1 — Overview metrics for the admin dashboard.
     */
    public function overview(): array
    {
        $today = Carbon::today();

        return [
            'total_sales'      => (float) Order::where('status', '!=', \App\Enums\OrderStatus::Cancelled->value)->sum('total'),
            'today_orders'     => Order::whereDate('created_at', $today)->count(),
            'today_sales'      => (float) Order::whereDate('created_at', $today)
                ->where('status', '!=', \App\Enums\OrderStatus::Cancelled->value)
                ->sum('total'),
            'total_products'   => Product::count(),
            'total_customers'  => User::role('customer')->count(),
            'low_stock_count'  => Product::where('stock', '<=', 5)->count(),
            'pending_orders'   => Order::where('status', \App\Enums\OrderStatus::Pending->value)->count(),
        ];
    }

    /**
     * B16-Step 2 — Revenue chart data grouped by day/week/month.
     */
    public function revenueChart(string $period = 'day', ?string $from = null, ?string $to = null): array
    {
        $from = $from ? Carbon::parse($from) : Carbon::today()->subDays(29);
        $to = $to ? Carbon::parse($to) : Carbon::today();

        $format = match ($period) {
            'week'  => '%x-W%v',
            'month' => '%Y-%m',
            default => '%Y-%m-%d',
        };

        $rows = Order::query()
            ->selectRaw("DATE_FORMAT(created_at, '{$format}') as period, SUM(total) as revenue, COUNT(*) as orders_count")
            ->where('status', '!=', \App\Enums\OrderStatus::Cancelled->value)
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        return $rows->map(fn ($row) => [
            'period'       => $row->period,
            'revenue'      => (float) $row->revenue,
            'orders_count' => (int) $row->orders_count,
        ])->toArray();
    }

    /**
     * B16-Step 3 — Sales report: totals + breakdown by status.
     */
    public function salesReport(?string $from = null, ?string $to = null): array
    {
        $query = Order::query();

        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        $byStatus = (clone $query)
            ->selectRaw('status, COUNT(*) as count, SUM(total) as total')
            ->groupBy('status')
            ->get()
            ->map(fn ($row) => [
                'status' => $row->status,
                'count'  => (int) $row->count,
                'total'  => (float) $row->total,
            ]);

        return [
            'total_orders'  => (clone $query)->count(),
            'total_revenue' => (float) (clone $query)
                ->where('status', '!=', \App\Enums\OrderStatus::Cancelled->value)
                ->sum('total'),
            'by_status'     => $byStatus,
        ];
    }

    /**
     * B16-Step 4 — Product report: best sellers + low performers.
     */
    public function productReport(int $limit = 10): array
    {
        $bestSellers = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', '!=', \App\Enums\OrderStatus::Cancelled->value)
            ->selectRaw('order_items.product_id, order_items.product_name, SUM(order_items.quantity) as total_sold, SUM(order_items.line_total) as total_revenue')
            ->groupBy('order_items.product_id', 'order_items.product_name')
            ->orderByDesc('total_sold')
            ->limit($limit)
            ->get();

        $lowPerformers = DB::table('products')
            ->leftJoin('order_items', 'order_items.product_id', '=', 'products.id')
            ->selectRaw('products.id, products.name, COALESCE(SUM(order_items.quantity), 0) as total_sold')
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold')
            ->limit($limit)
            ->get();

        return [
            'best_sellers'   => $bestSellers,
            'low_performers' => $lowPerformers,
        ];
    }

    /**
     * B16-Step 5 — Customer report: top spenders + new vs returning.
     */
    public function customerReport(int $limit = 10): array
    {
        $topSpenders = Order::query()
            ->where('status', '!=', \App\Enums\OrderStatus::Cancelled->value)
            ->selectRaw('customer_id, COUNT(*) as orders_count, SUM(total) as total_spent')
            ->groupBy('customer_id')
            ->orderByDesc('total_spent')
            ->limit($limit)
            ->with('customer:id,name,email')
            ->get()
            ->map(fn ($row) => [
                'customer'      => $row->customer,
                'orders_count'  => (int) $row->orders_count,
                'total_spent'   => (float) $row->total_spent,
            ]);

        $newCustomers = User::role('customer')
            ->whereDate('created_at', '>=', Carbon::today()->subDays(29))
            ->count();

        $returningCustomers = Order::query()
            ->selectRaw('customer_id, COUNT(*) as orders_count')
            ->groupBy('customer_id')
            ->having('orders_count', '>', 1)
            ->get()
            ->count();

        return [
            'top_spenders'         => $topSpenders,
            'new_customers_30d'    => $newCustomers,
            'returning_customers'  => $returningCustomers,
        ];
    }

    /**
     * B16-Step 6 — Inventory report: stock levels + out-of-stock list.
     */
    public function inventoryReport(): array
    {
        return [
            'total_products'    => Product::count(),
            'out_of_stock'      => Product::where('stock', 0)->count(),
            'low_stock'         => Product::whereBetween('stock', [1, 5])->get(['id', 'name', 'stock']),
            'out_of_stock_list' => Product::where('stock', 0)->get(['id', 'name']),
        ];
    }
}