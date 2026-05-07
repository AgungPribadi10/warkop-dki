<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    public function callback(Request $request)
    {
        try {
            $notification = $request->all();
            $this->paymentService->handleNotification($notification);

            return response()->json([
                'status' => 'success',
                'message' => 'Notification processed successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Midtrans Callback Error: ' . $e->getMessage(), [
                'payload' => $request->all()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
