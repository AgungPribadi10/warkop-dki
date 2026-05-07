<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use Midtrans\Config;
use Midtrans\Snap;

class PaymentService
{
    public function __construct(private NotificationService $notificationService)
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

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
                        $order->load(['orderItems', 'payment', 'reservation.meja']),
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
     * Dapatkan SNAP Token dari Midtrans.
     */
    public function getSnapToken(Order $order): string
    {
        $params = [
            'transaction_details' => [
                'order_id' => $order->order_code,
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email' => $order->customer_email,
                'phone' => $order->customer_phone,
            ],
        ];

        // Pastikan array item_details bersih
        $items = $order->orderItems->map(function ($item) {
            return [
                'id' => 'MENU-' . $item->menu_id,
                'price' => (int) $item->menu_price,
                'quantity' => $item->quantity,
                'name' => $item->menu_name ?? ($item->menu ? $item->menu->name : 'Menu'),
            ];
        })->toArray();

        // Tambahkan pajak sebagai item jika ada
        if ($order->tax > 0) {
            $items[] = [
                'id' => 'TAX',
                'price' => (int) $order->tax,
                'quantity' => 1,
                'name' => 'Pajak (10%)',
            ];
        }

        $params['item_details'] = $items;

        return Snap::getSnapToken($params);
    }

    /**
     * Update status order berdasarkan callback Midtrans.
     */
    public function handleNotification(array $notification): void
    {
        $transaction = $notification['transaction_status'];
        $type = $notification['payment_type'];
        $orderCode = $notification['order_id'];
        $fraud = $notification['fraud_status'];

        $order = Order::where('order_code', $orderCode)->first();

        if (!$order) {
            Log::error('Midtrans Notification: Order not found', ['order_code' => $orderCode]);
            return;
        }

        DB::transaction(function () use ($order, $transaction, $type, $fraud) {
            $payment = $order->payment;

            if ($transaction == 'capture') {
                if ($type == 'credit_card') {
                    if ($fraud == 'challenge') {
                        $this->updateToPending($order, $payment);
                    } else {
                        $this->updateToPaid($order, $payment);
                    }
                }
            } else if ($transaction == 'settlement') {
                $this->updateToPaid($order, $payment);
            } else if ($transaction == 'pending') {
                $this->updateToPending($order, $payment);
            } else if ($transaction == 'deny') {
                $this->updateToFailed($order, $payment);
            } else if ($transaction == 'expire') {
                $this->updateToFailed($order, $payment);
            } else if ($transaction == 'cancel') {
                $this->updateToFailed($order, $payment);
            }
        });
    }

    private function updateToPaid(Order $order, Payment $payment)
    {
        $payment->update([
            'payment_status' => Payment::STATUS_PAID,
            'paid_at' => now(),
        ]);
        $order->update(['status' => Order::STATUS_PAID]);

        if ($order->reservation_id) {
            Reservation::where('id', $order->reservation_id)
                ->update(['status' => Reservation::STATUS_CONFIRMED]);
        }

        $this->notificationService->sendOrderNotification($order->load(['orderItems', 'payment', 'reservation.meja']), 'email');
    }

    private function updateToPending(Order $order, Payment $payment)
    {
        $payment->update(['payment_status' => Payment::STATUS_PENDING]);
        $order->update(['status' => Order::STATUS_PENDING]);
    }

    private function updateToFailed(Order $order, Payment $payment)
    {
        $payment->update(['payment_status' => Payment::STATUS_FAILED]);
        $order->update(['status' => Order::STATUS_CANCELLED]);

        if ($order->reservation_id) {
            Reservation::where('id', $order->reservation_id)
                ->update(['status' => Reservation::STATUS_CANCELLED]);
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
