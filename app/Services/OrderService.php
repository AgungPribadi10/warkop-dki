<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(private CartService $cartService) {}

    /**
     * Buat order beserta order items dari cart.
     * Semua operasi dalam satu DB transaction.
     */
    public function createOrder(array $customerData, ?int $reservationId = null): Order
    {
        $cartItems = $this->cartService->getItems();

        if (empty($cartItems)) {
            throw new \Exception('Keranjang belanja kosong.');
        }

        return DB::transaction(function () use ($cartItems, $customerData, $reservationId) {
            $subtotal = array_sum(array_column($cartItems, 'subtotal'));
            $taxRate  = config('warkop.tax_rate', 0);
            $tax      = (int) round($subtotal * $taxRate);
            $total    = $subtotal + $tax;

            // 1. Buat Order
            $order = Order::create([
                'reservation_id'  => $reservationId,
                'customer_name'   => $customerData['customer_name'],
                'customer_phone'  => $customerData['customer_phone'],
                'customer_email'  => $customerData['customer_email'],
                'subtotal'        => $subtotal,
                'tax'             => $tax,
                'total'           => $total,
                'status'          => Order::STATUS_PENDING,
                'notes'           => $customerData['notes'] ?? null,
            ]);

            // 2. Buat Order Items (snapshot harga)
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'menu_id'    => $item['menu_id'],
                    'menu_name'  => $item['name'],
                    'menu_price' => $item['price'],
                    'quantity'   => $item['quantity'],
                    'subtotal'   => $item['subtotal'],
                ]);
            }

            // 3. Kosongkan cart
            $this->cartService->clear();

            return $order->load('orderItems');
        });
    }
}
