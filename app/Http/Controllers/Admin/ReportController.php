<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query();

        if (
            $request->filled('from_date')
            &&
            $request->filled('to_date')
        ) {

            $query->whereDate(
                'created_at',
                '>=',
                $request->from_date
            )
                ->whereDate(
                    'created_at',
                    '<=',
                    $request->to_date
                );
        }

        $orders = $query
            ->latest()
            ->paginate(20);

        $totalRevenue = $query
            ->sum('final_amount');

        $todayRevenue = Order::whereDate(
            'created_at',
            today()
        )->sum('final_amount');

        $monthRevenue = Order::whereMonth(
            'created_at',
            now()->month
        )
            ->whereYear(
                'created_at',
                now()->year
            )
            ->sum('final_amount');

        return view(
            'admin.reports.index',
            compact(
                'orders',
                'totalRevenue',
                'todayRevenue',
                'monthRevenue'
            )
        );
    }
}