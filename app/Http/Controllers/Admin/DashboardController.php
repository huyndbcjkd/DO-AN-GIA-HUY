<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = \App\Models\Order::count();
        $totalCustomers = \App\Models\User::where('role', 'customer')->count();
        $totalProducts = \App\Models\Product::count();
        $totalRevenue = \App\Models\Order::where('status', 'completed')->sum('total');
        
        $recentOrders = \App\Models\Order::with('user')->orderBy('created_at', 'desc')->limit(10)->get();
        
        return view('admin.dashboard', compact('totalOrders', 'totalCustomers', 'totalProducts', 'totalRevenue', 'recentOrders'));
    }
}
