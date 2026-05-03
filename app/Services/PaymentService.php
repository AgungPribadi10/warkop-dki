<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    public function __construct(private NotificationService $notificationService) {}

    /**
     * Buat entri payment baru dengan status pending.
     */
    public function createPayment(Order $order, string $method): Payment
    {
        return Payment::create([
            'order_id'       => $order->id,
            'payment_method' => $method,
            'payment_status' => Payment::STATUS_PENDING,
            'amount'         => $order->total,
        ]);
    }

    /**
     * Proses pembayaran (simulasi: langsung sukses).
     *
     * ── LOGIKA SINKRONISASI STATUS ──
     * Sukses:
     *   payment  → paid
     *   order    → paid
     *   reservation → confirmed
     *
     * Gagal:
     *   payment  → failed
     *   order    → cancelled
     *   reservation → cancelled
     */
    public function processPayment(Payment $payment): bool
    {
        try {
            DB::transaction(function () use ($payment) {
                // Simulasi: selalu sukses
                $success = $this->simulatePaymentGateway($payment);

                $order = $payment->order()->lockForUpdate()->first();

                if ($success) {
                    // ✅ Sukses
                    $payment->update([
                        'payment_status' => Payment::STATUS_PAID,
                        'paid_at'        => now(),
                    ]);

                    $order->update(['status' => Order::STATUS_PAID]);

                    // Sync reservasi jika ada
                    if ($order->reservation_id) {
                        Reservation::where('id', $order->reservation_id)
                            ->update(['status' => Reservation::STATUS_CONFIRMED]);
                    }

                    // Kirim notifikasi setelah status sync
                    $this->notificationService->sendOrderNotification(
                        $order->load(['orderItems', 'payment', 'reservation.table']),
                        'email'
                    );
                } else {
                    // ❌ Gagal
                    $payment->update(['payment_status' => Payment::STATUS_FAILED]);
                    $order->update(['status' => Order::STATUS_CANCELLED]);

                    if ($order->reservation_id) {
                        Reservation::where('id', $order->reservation_id)
                            ->update(['status' => Reservation::STATUS_CANCELLED]);
                    }
                }
            });

            return $payment->fresh()->payment_status === Payment::STATUS_PAID;

        } catch (\Exception $e) {
            Log::error('PaymentService::processPayment error', [
                'payment_id' => $payment->id,
                'message'    => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Simulasi payment gateway.
     * Ganti method ini dengan integrasi Midtrans/Xendit di masa depan.
     */
    private function simulatePaymentGateway(Payment $payment): bool
    {
        // Simulasi: selalu return true (berhasil)
        return true;
    }
}
