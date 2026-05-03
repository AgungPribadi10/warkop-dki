<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    /**
     * Show the attendance page for the logged-in karyawan.
     * Only shows the current user's own attendance history.
     */
    public function index()
    {
        $userId = Auth::id();

        $attendances = Attendance::where('user_id', $userId)
            ->latest()
            ->paginate(15);

        // Check if there is an active (open) shift today
        $activeAttendance = Attendance::where('user_id', $userId)
            ->where('date', today()->toDateString())
            ->whereNull('clock_out')
            ->first();

        $todayAttendance = Attendance::where('user_id', $userId)
            ->where('date', today()->toDateString())
            ->first();

        // Get QR token for display
        $qrToken = Auth::user()->qr_token;

        return view('karyawan.absensi', compact('attendances', 'activeAttendance', 'todayAttendance', 'qrToken'));
    }

    /**
     * Record clock-in for the authenticated karyawan.
     */
    public function clockIn()
    {
        $userId = Auth::id();

        // Guard: already clocked in, not yet clocked out
        $active = Attendance::where('user_id', $userId)
            ->where('date', today()->toDateString())
            ->whereNull('clock_out')
            ->first();

        if ($active) {
            return back()->with('error', 'Anda masih dalam masa shift. Lakukan absen pulang terlebih dahulu.');
        }

        // Determine status: late if after 08:30
        $status = now()->format('H:i') > '08:30' ? 'late' : 'present';

        Attendance::create([
            'user_id'  => $userId,
            'date'     => today()->toDateString(),
            'clock_in' => now()->toTimeString(),
            'status'   => $status,
        ]);

        $msg = $status === 'late'
            ? '⚠️ Absen masuk tercatat, tetapi Anda TERLAMBAT!'
            : '✅ Absen masuk berhasil. Selamat bekerja!';

        return back()->with('success', $msg);
    }

    /**
     * Record clock-out for the authenticated karyawan.
     */
    public function clockOut()
    {
        $attendance = Attendance::where('user_id', Auth::id())
            ->where('date', today()->toDateString())
            ->whereNull('clock_out')
            ->latest()
            ->first();

        if (! $attendance) {
            return back()->with('error', 'Gagal: Anda belum melakukan absen masuk hari ini.');
        }

        $attendance->update([
            'clock_out' => now()->toTimeString(),
        ]);

        return back()->with('success', '🏠 Shift selesai! Terima kasih atas kerja keras Anda hari ini.');
    }

    /**
     * QR Scan endpoint — validates QR token via AJAX.
     * Security: token must match the authenticated user.
     */
    public function scanQr(Request $request)
    {
        $request->validate([
            'qr_token' => 'required|string|max:64',
        ]);

        $scannedToken = $request->input('qr_token');
        
        // ── Security: Validate Dynamic Server Token ──
        // This ensures the employee is physically present to scan the rotating QR on Admin screen
        $secret = config('app.key');
        $timeWindow = floor(time() / 30);
        
        // Check current and previous 30s window (to handle split-second overlaps)
        $token1 = substr(hash_hmac('sha256', $timeWindow, $secret), 0, 16);
        $token2 = substr(hash_hmac('sha256', $timeWindow - 1, $secret), 0, 16);

        if ($scannedToken !== $token1 && $scannedToken !== $token2) {
            return response()->json([
                'success' => false,
                'message' => '❌ QR Code tidak valid! Silakan scan ulang QR terbaru yang ada di layar Admin.',
            ], 403);
        }

        $user = Auth::user();

        $userId = $user->id;
        $today  = today()->toDateString();

        // Check existing attendance today
        $existing = Attendance::where('user_id', $userId)
            ->where('date', $today)
            ->latest()
            ->first();

        // ── Case 1: No attendance yet → Clock In ──
        if (!$existing) {
            $status = now()->format('H:i') > '08:30' ? 'late' : 'present';

            Attendance::create([
                'user_id'  => $userId,
                'date'     => $today,
                'clock_in' => now()->toTimeString(),
                'status'   => $status,
            ]);

            $msg = $status === 'late'
                ? '⚠️ Absen masuk tercatat — Anda TERLAMBAT! (' . now()->format('H:i') . ')'
                : '✅ Absen masuk berhasil! (' . now()->format('H:i') . ')';

            return response()->json([
                'success' => true,
                'type'    => 'clock_in',
                'status'  => $status,
                'time'    => now()->format('H:i:s'),
                'message' => $msg,
            ]);
        }

        // ── Case 2: Already clocked in, no clock out → Clock Out ──
        if ($existing && !$existing->clock_out) {
            // Prevent rapid double-scan (min 5 minutes between in/out)
            $clockInTime = \Carbon\Carbon::parse($existing->date . ' ' . $existing->clock_in);
            if (now()->diffInMinutes($clockInTime) < 5) {
                return response()->json([
                    'success' => false,
                    'message' => '⏳ Terlalu cepat! Minimal 5 menit setelah absen masuk.',
                ], 429);
            }

            $existing->update(['clock_out' => now()->toTimeString()]);

            return response()->json([
                'success' => true,
                'type'    => 'clock_out',
                'time'    => now()->format('H:i:s'),
                'message' => '🏠 Absen pulang berhasil! (' . now()->format('H:i') . ') Terima kasih!',
            ]);
        }

        // ── Case 3: Already completed today ──
        return response()->json([
            'success' => false,
            'message' => '📋 Anda sudah menyelesaikan shift hari ini. (Masuk: ' . $existing->clock_in . ', Pulang: ' . $existing->clock_out . ')',
        ], 422);
    }
}
