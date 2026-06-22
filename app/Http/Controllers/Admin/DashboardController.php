<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Dashboard Stats
        |--------------------------------------------------------------------------
        */
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalCategories = Category::count();
        $totalCustomers = User::role('customer')->count();

        $totalSales = Order::where('status', 'delivered')
            ->sum('final_amount');

        $latestOrders = Order::latest()
            ->take(10)
            ->get();

        $lowStockProducts = Product::where('stock', '<=', 5)
            ->orderBy('stock')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | This Week Sales (Last 7 Days)
        |--------------------------------------------------------------------------
        */
        $weekSales = Order::select(
            DB::raw('DATE(created_at) as day'),
            DB::raw('SUM(final_amount) as total')
        )
            ->whereDate('created_at', '>=', now()->subDays(6))
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $weekLabels = [];
        $weekTotals = [];

        foreach ($weekSales as $sale) {
            $weekLabels[] = date('D', strtotime($sale->day)); // Mon Tue Wed
            $weekTotals[] = $sale->total;
        }

        /*
        |--------------------------------------------------------------------------
        | Monthly Sales
        |--------------------------------------------------------------------------
        */
        $monthlySales = Order::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(final_amount) as total')
        )
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthlyLabels = [];
        $monthlyTotals = [];

        foreach ($monthlySales as $sale) {
            $monthlyLabels[] = date('M', mktime(0, 0, 0, $sale->month, 1));
            $monthlyTotals[] = $sale->total;
        }

        /*
        |--------------------------------------------------------------------------
        | Weekly Sales
        |--------------------------------------------------------------------------
        */
        $weeklySales = Order::select(
            DB::raw('WEEK(created_at) as week'),
            DB::raw('SUM(final_amount) as total')
        )
            ->whereYear('created_at', now()->year)
            ->groupBy('week')
            ->orderBy('week')
            ->take(8)
            ->get();

        $weeklyLabels = [];
        $weeklyTotals = [];

        foreach ($weeklySales as $sale) {
            $weeklyLabels[] = 'Week ' . $sale->week;
            $weeklyTotals[] = $sale->total;
        }

        /*
        |--------------------------------------------------------------------------
        | Yearly Sales
        |--------------------------------------------------------------------------
        */
        $yearlySales = Order::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('SUM(final_amount) as total')
        )
            ->groupBy('year')
            ->orderBy('year')
            ->get();

        $yearlyLabels = [];
        $yearlyTotals = [];

        foreach ($yearlySales as $sale) {
            $yearlyLabels[] = $sale->year;
            $yearlyTotals[] = $sale->total;
        }

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalCategories',
            'totalCustomers',
            'totalSales',
            'latestOrders',
            'lowStockProducts',
            'weekLabels',
            'weekTotals',
            'monthlyLabels',
            'monthlyTotals',
            'weeklyLabels',
            'weeklyTotals',
            'yearlyLabels',
            'yearlyTotals'
        ));
    }
}