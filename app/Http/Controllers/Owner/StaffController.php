<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;

class StaffController extends Controller
{
    public function index()
    {
        // All staff (admin + karyawan)
        $staff = User::whereIn('role', ['admin', 'karyawan'])
                     ->orderBy('role')
                     ->orderBy('name')
                     ->get();

        // Today's attendance keyed by user_id for O(1) lookup
        $todayAttendances = Attendance::whereDate('date', today())
                                      ->get()
                                      ->keyBy('user_id');

        // Attendance history for last 7 days per staff member
        $history = Attendance::whereIn('user_id', $staff->pluck('id'))
                              ->where('date', '>=', today()->subDays(6))
                              ->orderBy('date', 'desc')
                              ->get()
                              ->groupBy('user_id');

        // Summary stats
        $summaryStats = [
            'total_staff'   => $staff->count(),
            'hadir'         => $todayAttendances->where('status', 'present')->count(),
            'terlambat'     => $todayAttendances->where('status', 'late')->count(),
            'tidak_hadir'   => $staff->count() - $todayAttendances->count(),
        ];

        return view('owner.staff', compact('staff', 'todayAttendances', 'history', 'summaryStats'));
    }
}
