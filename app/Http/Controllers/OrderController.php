<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PaymentService;

class OrderController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private OrderService $orderService,
        private PaymentService $paymentService
    ) {}

    public function create()
    {
        if ($this->cartService->isEmpty()) {
            return redirect()->route('menu.index')
                ->with('error', 'Keranjang belanja Anda kosong. Silakan pilih menu terlebih dahulu.');
        }

        $items         = $this->cartService->getItems();
        $subtotal      = $this->cartService->getTotal();
        $taxRate       = config('warkop.tax_rate', 0);
        $tax           = (int) round($subtotal * $taxRate);
        $total         = $subtotal + $tax;
        $paymentMethods = config('warkop.payment_methods');
        $cartCount     = $this->cartService->getCount();

        // Ambil reservation_id dari session jika ada
        $reservationId = session('reservation_id');
        $reservation = null;
        if ($reservationId) {
            $reservation = \App\Models\Reservation::find($reservationId);
        }

        return view('order.create', compact(
            'items', 'subtotal', 'tax', 'total',
            'paymentMethods', 'cartCount', 'reservationId', 'reservation'
        ));
    }

    public function store(StoreOrderRequest $request)
    {
        if ($this->cartService->isEmpty()) {
            return redirect()->route('menu.index')
                ->with('error', 'Keranjang belanja kosong.');
        }

        try {
            // Buat order
            $order = $this->orderService->createOrder(
                $request->validated(),
                $request->input('reservation_id') ? (int) $request->input('reservation_id') : null
            );

            // Buat payment
            $payment = $this->paymentService->createPayment($order, $request->payment_method);

            // Redirect ke halaman order detail untuk konfirmasi bayar
            return redirect()->route('order.show', $order->order_code)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal membuat pesanan: ' . $e->getMessage());
        }
    }

    public function show(string $code)
    {
        $order = Order::where('order_code', $code)
            ->with(['orderItems', 'payment', 'reservation.meja'])
            ->firstOrFail();

        $cartCount = $this->cartService->getCount();

        $snapToken = null;
        if ($order->status === Order::STATUS_PENDING) {
            try {
                $snapToken = $this->paymentService->getSnapToken($order);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Midtrans Snap Token Error: ' . $e->getMessage());
            }
        }

        return view('order.show', compact('order', 'cartCount', 'snapToken'));
    }
}
