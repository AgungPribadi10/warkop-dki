<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Owner User ───────────────────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'owner@warkopdk93.com'],
            [
                'name'     => 'Owner Warkop DKI 93',
                'password' => Hash::make('password'),
                'role'     => 'owner',
                'qr_token' => 'QR-OWNER-' . \Illuminate\Support\Str::random(16),
            ]
        );

        // ─── Admin User ───────────────────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@warkopdk93.com'],
            [
                'name'     => 'Admin Warkop DKI 93',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'qr_token' => 'QR-ADMIN-' . \Illuminate\Support\Str::random(16),
            ]
        );

        // ─── Karyawan Users (10 orang) ────────────────────────────────────────
        $karyawanList = [
            ['name' => 'Budi Santoso',    'email' => 'budi@warkopdk93.com'],
            ['name' => 'Siti Rahayu',     'email' => 'siti@warkopdk93.com'],
            ['name' => 'Agus Pratama',    'email' => 'agus@warkopdk93.com'],
            ['name' => 'Dewi Lestari',    'email' => 'dewi@warkopdk93.com'],
            ['name' => 'Rudi Hermawan',   'email' => 'rudi@warkopdk93.com'],
            ['name' => 'Rina Wulandari',  'email' => 'rina@warkopdk93.com'],
            ['name' => 'Eko Saputra',     'email' => 'eko@warkopdk93.com'],
            ['name' => 'Fitri Handayani', 'email' => 'fitri@warkopdk93.com'],
            ['name' => 'Hadi Kurniawan',  'email' => 'hadi@warkopdk93.com'],
            ['name' => 'Mega Putri',      'email' => 'mega@warkopdk93.com'],
        ];

        foreach ($karyawanList as $k) {
            User::firstOrCreate(
                ['email' => $k['email']],
                [
                    'name'     => $k['name'],
                    'password' => Hash::make('password'),
                    'role'     => 'karyawan',
                    'qr_token' => 'QR-' . strtoupper(\Illuminate\Support\Str::random(24)),
                ]
            );
        }


        // ─── Tables (Meja) ────────────────────────────────────────────────────
        $tables = [
            ['number' => 'A1', 'capacity' => 4,  'location' => 'indoor'],
            ['number' => 'A2', 'capacity' => 4,  'location' => 'indoor'],
            ['number' => 'A3', 'capacity' => 6,  'location' => 'indoor'],
            ['number' => 'A4', 'capacity' => 6,  'location' => 'indoor'],
            ['number' => 'B1', 'capacity' => 4,  'location' => 'outdoor'],
            ['number' => 'B2', 'capacity' => 4,  'location' => 'outdoor'],
            ['number' => 'B3', 'capacity' => 6,  'location' => 'outdoor'],
            ['number' => 'B4', 'capacity' => 8,  'location' => 'outdoor'],
            ['number' => 'VIP1', 'capacity' => 10, 'location' => 'vip'],
            ['number' => 'VIP2', 'capacity' => 12, 'location' => 'vip'],
        ];

        foreach ($tables as $t) {
            Table::firstOrCreate(['number' => $t['number']], array_merge($t, ['is_active' => true]));
        }

        // ─── Categories ──────────────────────────────────────────────────────
        $categories = [
            ['name' => 'Kopi Panas',     'slug' => 'kopi-panas',     'sort_order' => 1],
            ['name' => 'Kopi Dingin',    'slug' => 'kopi-dingin',    'sort_order' => 2],
            ['name' => 'Non-Kopi',       'slug' => 'non-kopi',       'sort_order' => 3],
            ['name' => 'Makanan Ringan', 'slug' => 'makanan-ringan', 'sort_order' => 4],
            ['name' => 'Makanan Berat',  'slug' => 'makanan-berat',  'sort_order' => 5],
        ];

        foreach ($categories as $c) {
            Category::firstOrCreate(['slug' => $c['slug']], array_merge($c, ['is_active' => true]));
        }

        $kopiPanas    = Category::where('slug', 'kopi-panas')->first();
        $kopiDingin   = Category::where('slug', 'kopi-dingin')->first();
        $nonKopi      = Category::where('slug', 'non-kopi')->first();
        $makananRingan= Category::where('slug', 'makanan-ringan')->first();
        $makananBerat = Category::where('slug', 'makanan-berat')->first();

        // ─── Menus ────────────────────────────────────────────────────────────
        $menus = [
            // Kopi Panas
            ['category_id' => $kopiPanas->id, 'name' => 'Kopi Tubruk',     'price' => 12000,  'description' => 'Kopi hitam tradisional khas warung kopi.'],
            ['category_id' => $kopiPanas->id, 'name' => 'Kopi Susu Panas', 'price' => 15000,  'description' => 'Kopi dengan susu segar yang creamy.'],
            ['category_id' => $kopiPanas->id, 'name' => 'Americano',       'price' => 18000,  'description' => 'Espresso dengan tambahan air panas.'],
            ['category_id' => $kopiPanas->id, 'name' => 'Cappuccino',      'price' => 22000,  'description' => 'Espresso dengan foam susu yang lembut.'],
            // Kopi Dingin
            ['category_id' => $kopiDingin->id,'name' => 'Es Kopi Susu',   'price' => 18000,  'description' => 'Kopi susu segar dengan es batu.'],
            ['category_id' => $kopiDingin->id,'name' => 'Es Kopi Gula Aren','price' => 20000, 'description' => 'Kopi dengan gula aren pilihan yang manis alami.'],
            ['category_id' => $kopiDingin->id,'name' => 'Cold Brew',       'price' => 22000,  'description' => 'Kopi diseduh dingin selama 12 jam.'],
            ['category_id' => $kopiDingin->id,'name' => 'Iced Latte',      'price' => 25000,  'description' => 'Espresso dingin dengan susu segar.'],
            // Non-Kopi
            ['category_id' => $nonKopi->id,   'name' => 'Teh Tarik',       'price' => 12000,  'description' => 'Teh susu dengan teknik tarik khas Malaysia.'],
            ['category_id' => $nonKopi->id,   'name' => 'Es Teh Manis',    'price' => 8000,   'description' => 'Teh manis segar dengan es batu.'],
            ['category_id' => $nonKopi->id,   'name' => 'Jus Alpukat',     'price' => 20000,  'description' => 'Jus alpukat segar dengan susu dan coklat.'],
            ['category_id' => $nonKopi->id,   'name' => 'Coklat Panas',    'price' => 18000,  'description' => 'Minuman coklat kaya rasa yang menenangkan.'],
            // Makanan Ringan
            ['category_id' => $makananRingan->id,'name' => 'Roti Bakar',   'price' => 12000,  'description' => 'Roti bakar dengan pilihan topping manis.'],
            ['category_id' => $makananRingan->id,'name' => 'Pisang Goreng Keju','price' => 15000,'description' => 'Pisang goreng renyah dengan taburan keju.'],
            ['category_id' => $makananRingan->id,'name' => 'Singkong Goreng','price' => 12000, 'description' => 'Singkong goreng garing dengan sambal.'],
            // Makanan Berat
            ['category_id' => $makananBerat->id,'name' => 'Nasi Goreng Spesial','price' => 25000,'description' => 'Nasi goreng dengan telur, ayam, dan sayuran segar.'],
            ['category_id' => $makananBerat->id,'name' => 'Mie Goreng',    'price' => 22000,  'description' => 'Mie goreng dengan bumbu khas Warkop DKI.'],
            ['category_id' => $makananBerat->id,'name' => 'Indomie Rebus', 'price' => 15000,  'description' => 'Indomie kuah lezat dengan telur mata sapi.'],
        ];

        foreach ($menus as $m) {
            $slug = \Illuminate\Support\Str::slug($m['name']);
            Menu::firstOrCreate(
                ['slug' => $slug],
                array_merge($m, ['slug' => $slug, 'is_available' => true])
            );
        }
    }
}
