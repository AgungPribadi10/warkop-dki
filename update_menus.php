<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

App\Models\Menu::whereIn('slug', ['cold-brew', 'iced-latte'])->delete();
echo "Deleted cold-brew and iced-latte\n";

// Update categories for the rest if needed
$updates = [
    'indomie-rebus' => 5, // Makanan Berat
    'nasi-goreng-spesial' => 5, // Makanan Berat
    'mie-goreng' => 5, // Makanan Berat
    'roti-bakar' => 4, // Makanan Ringan
    'pisang-goreng-keju' => 4, // Makanan Ringan
    'singkong-goreng' => 4, // Makanan Ringan
];

foreach ($updates as $slug => $catId) {
    App\Models\Menu::where('slug', $slug)->update(['category_id' => $catId]);
    echo "Updated $slug to category $catId\n";
}
