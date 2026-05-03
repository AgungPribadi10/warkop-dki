<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('user')->latest()->paginate(20);
        
        // Cek apakah ada absensi yang SEDANG BERJALAN (sudah masuk tapi belum pulang)
        $activeAttendance = Attendance::where('user_id', Auth::id())
            ->where('date', today()->toDateString())
            ->whereNull('clock_out')
            ->first();

        return view('admin.attendance.index', compact('attendances', 'activeAttendance'));
    }

    public function clockIn()
    {
        // Cek apakah user sedang dalam shift (belum pulang)
        $active = Attendance::where('user_id', Auth::id())
            ->where('date', today()->toDateString())
            ->whereNull('clock_out')
            ->first();

        if ($active) {
            return back()->with('error', 'Anda masih dalam masa shift (belum absen pulang).');
        }

        Attendance::create([
            'user_id' => Auth::id(),
            'date' => today()->toDateString(),
            'clock_in' => now()->toTimeString(),
            'status' => 'present',
        ]);

        return back()->with('success', '✅ Berhasil melakukan absensi masuk. Selamat bekerja!');
    }

    public function clockOut()
    {
        $attendance = Attendance::where('user_id', Auth::id())
            ->where('date', today()->toDateString())
            ->whereNull('clock_out')
            ->latest()
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Gagal: Anda belum melakukan absensi masuk.');
        }

        $attendance->update([
            'clock_out' => now()->toTimeString(),
        ]);

        return back()->with('success', '🏠 Shift Selesai! Terima kasih atas kerja kerasnya hari ini.');
    }
}
