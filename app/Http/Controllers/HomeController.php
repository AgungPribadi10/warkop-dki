<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Services\CartService;

class HomeController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index()
    {
        $categories = Category::active()->with('availableMenus')->get();

        // Menu names yang punya gambar di folder hero
        $heroImageNames = [
            'Cappuccino',
            'Singkong Goreng',
            'Mie Goreng',
            'Es Kopi Gula Aren',
            'Pisang Goreng Keju',
            'Coklat Panas',
        ];

        // Ambil menu sesuai nama gambar yang tersedia
        $featuredMenus = Menu::available()
            ->with('category')
            ->whereIn('name', $heroImageNames)
            ->get()
            ->sortBy(fn($m) => array_search($m->name, $heroImageNames))
            ->values();

        // Fallback: jika kurang dari 6, tambahkan menu acak lainnya
        if ($featuredMenus->count() < 6) {
            $existing = $featuredMenus->pluck('id')->toArray();
            $extras   = Menu::available()->with('category')
                ->whereNotIn('id', $existing)
                ->inRandomOrder()
                ->limit(6 - $featuredMenus->count())
                ->get();
            $featuredMenus = $featuredMenus->merge($extras);
        }

        $cartCount = $this->cartService->getCount();

        return view('home', compact('categories', 'featuredMenus', 'cartCount'));
    }
}
