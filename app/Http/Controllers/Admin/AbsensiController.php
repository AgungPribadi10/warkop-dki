<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AbsensiController extends Controller
{
    public function index()
    {
        return view('admin.absensi.index');
    }

    /**
     * Generate a dynamic attendance token that rotates every 30 seconds.
     * To prevent "titip absen", we use a time-based window.
     */
    public function getToken()
    {
        // Simple strategy: a token that is valid for a specific 30-second window
        // We use the current minute and whether we are in the first or second 30s block
        $timeWindow = floor(time() / 30);
        $secret = config('app.key');
        
        // Generate a token for the current window
        $token = hash_hmac('sha256', $timeWindow, $secret);
        $token = substr($token, 0, 16); // Shorten for QR performance

        return response()->json([
            'token' => $token,
            'expires_in' => 30 - (time() % 30)
        ]);
    }
}
