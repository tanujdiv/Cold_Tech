<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::where(
            'user_id',
            auth()->id()
        )->count();

        $pendingOrders = Order::where(
            'user_id',
            auth()->id()
        )
        ->where('status', 'pending')
        ->count();

        $completedOrders = Order::where(
            'user_id',
            auth()->id()
        )
        ->where('status', 'delivered')
        ->count();

        return view(
            'front.dashboard.index',
            compact(
                'totalOrders',
                'pendingOrders',
                'completedOrders'
            )
        );
    }
}