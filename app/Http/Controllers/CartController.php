<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        $items     = $this->cart->getItems();
        $total     = $this->cart->getTotal();
        $cartCount = $this->cart->getCount();

        return view('cart.index', compact('items', 'total', 'cartCount'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'menu_id'  => ['required', 'integer', 'exists:menus,id'],
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:20'],
        ]);

        $this->cart->add(
            (int) $request->menu_id,
            (int) $request->get('quantity', 1)
        );

        if ($request->ajax()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Menu berhasil ditambahkan ke keranjang.',
                'cart_count' => $this->cart->getCount(),
                'cart_total' => $this->cart->getTotal(),
            ]);
        }

        return back()->with('success', 'Menu berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'menu_id'  => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:0', 'max:20'],
        ]);

        $this->cart->update(
            (int) $request->menu_id,
            (int) $request->quantity
        );

        if ($request->ajax()) {
            return response()->json([
                'success'    => true,
                'cart_count' => $this->cart->getCount(),
                'cart_total' => $this->cart->getTotal(),
                'items'      => $this->cart->getItems(),
            ]);
        }

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(int $menuId)
    {
        $this->cart->remove($menuId);

        if (request()->ajax()) {
            return response()->json([
                'success'    => true,
                'cart_count' => $this->cart->getCount(),
                'cart_total' => $this->cart->getTotal(),
            ]);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
