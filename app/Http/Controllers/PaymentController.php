<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PaymentService;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    /**
     * Proses pembayaran (simulasi klik bayar → langsung paid).
     */
    public function process(Payment $payment)
    {
        // Pastikan payment masih pending
        if ($payment->payment_status !== Payment::STATUS_PENDING) {
            return redirect()->route('order.show', $payment->order->order_code)
                ->with('info', 'Pembayaran sudah diproses sebelumnya.');
        }

        $success = $this->paymentService->processPayment($payment);

        $order = $payment->fresh()->order;

        if ($success) {
            return redirect()->route('order.show', $order->order_code)
                ->with('success', '✅ Pembayaran berhasil! Terima kasih telah memesan di Warkop DKI 93.');
        }

        return redirect()->route('order.show', $order->order_code)
            ->with('error', '❌ Pembayaran gagal. Silakan coba lagi.');
    }
}
