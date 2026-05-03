<?php

namespace App\Services;

use App\Mail\OrderCreatedMail;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Kirim notifikasi order ke kasir/owner.
     *
     * @param Order  $order   Order yang sudah di-load dengan relasi
     * @param string $channel 'email' | 'whatsapp' (future) | 'sms' (future)
     */
    public function sendOrderNotification(Order $order, string $channel = 'email'): void
    {
        try {
            match ($channel) {
                'email'     => $this->sendViaEmail($order),
                'whatsapp'  => $this->sendViaWhatsapp($order),
                'sms'       => $this->sendViaSms($order),
                default     => throw new \InvalidArgumentException("Channel tidak dikenal: {$channel}"),
            };
        } catch (\Exception $e) {
            // Gagal notifikasi TIDAK boleh menggagalkan transaksi utama
            Log::error('NotificationService gagal kirim notifikasi', [
                'order_id' => $order->id,
                'channel'  => $channel,
                'error'    => $e->getMessage(),
            ]);
        }
    }

    // ─── Email (AKTIF) ───────────────────────────────────────────────────────

    private function sendViaEmail(Order $order): void
    {
        $recipient = config('warkop.cashier_email');

        Mail::to($recipient)->send(new OrderCreatedMail($order));

        Log::info('Email notifikasi terkirim', [
            'order_code' => $order->order_code,
            'to'         => $recipient,
        ]);
    }

    // ─── WhatsApp (FUTURE) ───────────────────────────────────────────────────

    private function sendViaWhatsapp(Order $order): void
    {
        // TODO: Implementasi dengan Fonnte / WaBlas / Twilio WhatsApp API
        // Contoh payload:
        // $message = $this->buildWhatsappMessage($order);
        // Http::post('https://api.fonnte.com/send', [
        //     'token'  => config('services.fonnte.token'),
        //     'target' => config('warkop.whatsapp_number'),
        //     'message'=> $message,
        // ]);

        Log::info('WhatsApp channel belum diimplementasi', ['order_code' => $order->order_code]);
        throw new \RuntimeException('WhatsApp channel belum diimplementasi.');
    }

    // ─── SMS (FUTURE / OPTIONAL) ─────────────────────────────────────────────

    private function sendViaSms(Order $order): void
    {
        // TODO: Implementasi dengan Twilio / Nexmo
        Log::info('SMS channel belum diimplementasi', ['order_code' => $order->order_code]);
        throw new \RuntimeException('SMS channel belum diimplementasi.');
    }

    // ─── Helper ─────────────────────────────────────────────────────────────

    private function buildWhatsappMessage(Order $order): string
    {
        $items = $order->orderItems->map(fn ($i) =>
            "- {$i->menu_name} x{$i->quantity} = {$i->formatted_subtotal}"
        )->join("\n");

        return "🧾 *Order Baru - Warkop DKI 93*\n\n" .
            "Kode: {$order->order_code}\n" .
            "Nama: {$order->customer_name}\n" .
            "No. HP: {$order->customer_phone}\n\n" .
            "*Pesanan:*\n{$items}\n\n" .
            "Total: {$order->formatted_total}\n" .
            "Metode: {$order->payment?->method_label}\n" .
            "Status: {$order->status_label}";
    }
}
