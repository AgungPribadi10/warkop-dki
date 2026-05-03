<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_revenue'       => Order::where('status', 'paid')->sum('total'),
            'today_revenue'       => Order::where('status', 'paid')->whereDate('updated_at', today())->sum('total'),
            'total_reservations'  => Reservation::count(),
            'today_reservations'  => Reservation::where('date', today()->toDateString())->count(),
            'total_orders'        => Order::count(),
            'pending_orders'      => Order::where('status', 'pending')->count(),
            'total_staff'         => User::whereIn('role', ['admin', 'karyawan'])->count(),
        ];

        // Revenue chart — last 7 days
        $chartData = [
            'labels'  => [],
            'revenue' => [],
            'orders'  => [],
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $chartData['labels'][]  = $date->format('d M');
            $chartData['revenue'][] = (int) Order::where('status', 'paid')->whereDate('updated_at', $date)->sum('total');
            $chartData['orders'][]  = Order::whereDate('created_at', $date)->count();
        }

        $recentOrders = Order::latest()->limit(5)->get();

        return view('owner.dashboard', compact('stats', 'chartData', 'recentOrders'));
    }
}
