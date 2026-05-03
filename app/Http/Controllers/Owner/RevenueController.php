<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Carbon;

class RevenueController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        // ── Revenue totals ──────────────────────────────
        $stats = [
            'today'         => Order::where('status', 'paid')
                                    ->whereDate('created_at', today())
                                    ->sum('total'),
            'this_month'    => Order::where('status', 'paid')
                                    ->whereYear('created_at',  $now->year)
                                    ->whereMonth('created_at', $now->month)
                                    ->sum('total'),
            'last_month'    => Order::where('status', 'paid')
                                    ->whereYear('created_at',  $now->copy()->subMonth()->year)
                                    ->whereMonth('created_at', $now->copy()->subMonth()->month)
                                    ->sum('total'),
            'all_time'      => Order::where('status', 'paid')->sum('total'),
            'today_count'   => Order::whereDate('created_at', today())->count(),
            'month_count'   => Order::whereYear('created_at',  $now->year)
                                    ->whereMonth('created_at', $now->month)
                                    ->count(),
            'cancelled'     => Order::where('status', 'cancelled')
                                    ->whereMonth('created_at', $now->month)
                                    ->count(),
        ];

        // ── 30-day chart (group by date) ────────────────
        $chart = ['labels' => [], 'revenue' => [], 'orders' => []];
        for ($i = 29; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $chart['labels'][]  = $date->format('d M');
            $chart['revenue'][] = (int) Order::where('status', 'paid')
                                             ->whereDate('created_at', $date)
                                             ->sum('total');
            $chart['orders'][]  = Order::whereDate('created_at', $date)->count();
        }

        // ── Top 5 menu items by revenue this month ───────
        $topMenus = \App\Models\OrderItem::selectRaw('menu_id, SUM(subtotal) as total_revenue, SUM(quantity) as total_qty')
            ->whereHas('order', fn($q) => $q->where('status', 'paid')
                ->whereMonth('created_at', $now->month)
                ->whereYear('created_at',  $now->year))
            ->with('menu:id,name')
            ->groupBy('menu_id')
            ->orderByDesc('total_revenue')
            ->limit(5)
            ->get();

        return view('owner.revenue', compact('stats', 'chart', 'topMenus'));
    }
}
