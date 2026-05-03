<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'today_reservations' => Reservation::where('date', today()->toDateString())->count(),
            'pending_orders'     => Order::where('status', 'pending')->count(),
            'today_orders'       => Order::whereDate('created_at', today())->count(),
            'today_revenue'      => Order::where('status', 'paid')->whereDate('updated_at', today())->sum('total'),
        ];

        $chartData = [
            'labels'  => [],
            'orders'  => [],
            'revenue' => [],
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $chartData['labels'][]  = $date->format('d M');
            $chartData['orders'][]  = Order::whereDate('created_at', $date)->count();
            $chartData['revenue'][] = (int) Order::where('status', 'paid')->whereDate('updated_at', $date)->sum('total');
        }

        $recentOrders       = Order::latest()->limit(5)->get();
        $upcomingReservations = Reservation::with('meja')->where('date', '>=', today())->orderBy('date')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'upcomingReservations', 'chartData'));
    }
}
