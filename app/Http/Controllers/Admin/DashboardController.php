<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Order;
use App\Models\Review;
use App\Models\Product;
use App\Models\SearchTerm;
use App\Support\Money;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController
{
    /**
     * Display the dashboard with its widgets.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $monthOrders = Order::withoutCanceledOrders()->where('created_at', '>=', now()->startOfMonth());
        $totalOrders = Order::withoutCanceledOrders()->count();

        return view('admin.dashboard.index', [
            'totalSales' => Order::totalSales(),
            'totalOrders' => $totalOrders,
            'totalProducts' => Product::withoutGlobalScope('active')->count(),
            'totalCustomers' => User::totalCustomers(),
            'monthSales' => Money::inDefaultCurrency((clone $monthOrders)->sum('total')),
            'monthOrders' => (clone $monthOrders)->count(),
            'averageOrder' => Money::inDefaultCurrency($totalOrders ? Order::withoutCanceledOrders()->avg('total') : 0),
            'openOrders' => Order::whereIn('status', [Order::PENDING, Order::PENDING_PAYMENT, Order::PROCESSING, Order::ON_HOLD])->count(),
            'salesChart' => $this->salesChart(),
            'ordersByStatus' => $this->ordersByStatus(),
            'topProducts' => $this->topProducts(),
            'latestSearchTerms' => $this->getLatestSearchTerms(),
            'latestOrders' => $this->getLatestOrders(),
            'latestReviews' => $this->getLatestReviews(),
        ]);
    }

    /**
     * Sales and order counts for the last 7 days, 30 days and 12 months.
     *
     * @return array
     */
    private function salesChart()
    {
        $orders = Order::select('total', 'created_at')
            ->withoutCanceledOrders()
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->get();

        $daily = function ($days) use ($orders) {
            $buckets = collect(range($days - 1, 0))->mapWithKeys(fn ($ago) => [now()->subDays($ago)->toDateString() => [0, 0]]);

            foreach ($orders as $order) {
                $key = $order->created_at->toDateString();

                if ($buckets->has($key)) {
                    [$sales, $count] = $buckets[$key];
                    $buckets[$key] = [$sales + $order->total->amount(), $count + 1];
                }
            }

            return $this->chartSeries($buckets, fn ($date) => Carbon::parse($date)->translatedFormat('j M'));
        };

        $months = collect(range(11, 0))->mapWithKeys(fn ($ago) => [now()->startOfMonth()->subMonths($ago)->format('Y-m') => [0, 0]]);

        foreach ($orders as $order) {
            $key = $order->created_at->format('Y-m');

            if ($months->has($key)) {
                [$sales, $count] = $months[$key];
                $months[$key] = [$sales + $order->total->amount(), $count + 1];
            }
        }

        return [
            'week' => $daily(7),
            'month' => $daily(30),
            'year' => $this->chartSeries($months, fn ($month) => Carbon::parse("{$month}-01")->translatedFormat('M Y')),
        ];
    }

    private function chartSeries($buckets, callable $label)
    {
        return [
            'labels' => $buckets->keys()->map($label)->values(),
            'sales' => $buckets->pluck(0)->map(fn ($sales) => round($sales, 2))->values(),
            'orders' => $buckets->pluck(1)->values(),
        ];
    }

    private function ordersByStatus()
    {
        return Order::select('status', DB::raw('count(*) as orders_count'))
            ->groupBy('status')
            ->orderByDesc('orders_count')
            ->pluck('orders_count', 'status');
    }

    private function topProducts()
    {
        $rows = DB::table('order_products')
            ->join('orders', 'orders.id', '=', 'order_products.order_id')
            ->whereNull('orders.deleted_at')
            ->whereNotIn('orders.status', [Order::CANCELED, Order::REFUNDED])
            ->select('order_products.product_id', DB::raw('sum(order_products.qty) as qty'), DB::raw('sum(order_products.line_total) as total'))
            ->groupBy('order_products.product_id')
            ->orderByDesc('qty')
            ->take(5)
            ->get();

        $products = Product::withoutGlobalScope('active')->withTrashed()->whereIn('id', $rows->pluck('product_id'))->get()->keyBy('id');

        return $rows->map(function ($row) use ($products) {
            $row->product = $products->get($row->product_id);
            $row->total = Money::inDefaultCurrency($row->total);

            return $row;
        })->filter(fn ($row) => $row->product);
    }

    private function getLatestSearchTerms()
    {
        return SearchTerm::where('results', '>', 0)->latest('updated_at')->take(5)->get();
    }

    /**
     * Get latest five orders.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getLatestOrders()
    {
        return Order::select([
            'id',
            'customer_first_name',
            'customer_last_name',
            'total',
            'status',
            'created_at',
        ])->latest()->take(6)->get();
    }

    /**
     * Get latest five reviews.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getLatestReviews()
    {
        return Review::select('id', 'product_id', 'reviewer_name', 'rating', 'created_at')
            ->has('product')
            ->with('product:id')
            ->latest()
            ->limit(5)
            ->get();
    }
}
