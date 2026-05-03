<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Services\CartService;

class MenuController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index()
    {
        $categories = Category::active()->with('availableMenus')->get();
        $cartCount  = $this->cartService->getCount();

        // Filter by category jika ada
        $activeCategory = request('kategori');
        $menus = Menu::available()
            ->with('category')
            ->when($activeCategory, function ($q) use ($activeCategory) {
                $q->whereHas('category', fn ($c) => $c->where('slug', $activeCategory));
            })
            ->paginate(12);

        return view('menu.index', compact('categories', 'menus', 'activeCategory', 'cartCount'));
    }

    public function show(string $slug)
    {
        $menu      = Menu::available()->where('slug', $slug)->with('category')->firstOrFail();
        $related   = Menu::available()->where('category_id', $menu->category_id)
                         ->where('id', '!=', $menu->id)->limit(4)->get();
        $cartCount = $this->cartService->getCount();

        return view('menu.show', compact('menu', 'related', 'cartCount'));
    }
}
