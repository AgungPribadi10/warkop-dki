<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Warkop DKI 93 - Business Configuration
    |--------------------------------------------------------------------------
    */

    'name' => env('APP_NAME', 'Warkop DKI 93'),

    // Email penerima notifikasi (kasir/owner)
    'cashier_email' => env('CASHIER_EMAIL', 'kasir@warkopdk93.com'),

    // Nomor WhatsApp untuk link chat (format: 628xxx)
    'whatsapp_number' => env('WARKOP_WHATSAPP', '6281234567890'),

    // Pajak PB1 (0 = tidak ada pajak, 0.1 = 10%)
    'tax_rate' => (float) env('WARKOP_TAX_RATE', 0),

    // Durasi sesi reservasi (dalam jam)
    'reservation_duration_hours' => 2,

    // Time slot yang tersedia untuk reservasi
    'reservation_time_slots' => [
        '08:00', '10:00', '12:00', '14:00',
        '16:00', '18:00', '20:00',
    ],

    // Status reservasi
    'reservation_statuses' => [
        'pending'   => 'Menunggu',
        'confirmed' => 'Dikonfirmasi',
        'cancelled' => 'Dibatalkan',
        'completed' => 'Selesai',
    ],

    // Status order
    'order_statuses' => [
        'pending'   => 'Menunggu',
        'paid'      => 'Dibayar',
        'cancelled' => 'Dibatalkan',
    ],

    // Status pembayaran
    'payment_statuses' => [
        'pending' => 'Menunggu',
        'paid'    => 'Berhasil',
        'failed'  => 'Gagal',
    ],

    // Metode pembayaran yang tersedia
    'payment_methods' => [
        'qris'          => 'QRIS',
        'bank_transfer' => 'Transfer Bank',
        'cash'          => 'Tunai',
    ],

    // Lokasi meja
    'table_locations' => [
        'indoor'  => 'Indoor',
        'outdoor' => 'Outdoor',
        'vip'     => 'VIP Room',
    ],
];
