<?php

namespace App\Services;

use App\Models\Menu;
use Illuminate\Support\Facades\Session;

class CartService
{
    private const SESSION_KEY = 'cart';

    // ─── Read ────────────────────────────────────────────────────────────────

    public function getItems(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }

    public function getTotal(): int
    {
        return array_sum(array_column($this->getItems(), 'subtotal'));
    }

    public function getCount(): int
    {
        return array_sum(array_column($this->getItems(), 'quantity'));
    }

    public function isEmpty(): bool
    {
        return empty($this->getItems());
    }

    // ─── Write ───────────────────────────────────────────────────────────────

    public function add(int $menuId, int $qty = 1): void
    {
        $menu = Menu::available()->findOrFail($menuId);
        $cart = $this->getItems();

        if (isset($cart[$menuId])) {
            $cart[$menuId]['quantity'] += $qty;
        } else {
            $cart[$menuId] = [
                'menu_id'  => $menu->id,
                'name'     => $menu->name,
                'price'    => $menu->price,
                'image'    => $menu->image_url,
                'quantity' => $qty,
            ];
        }

        $cart[$menuId]['subtotal'] = $cart[$menuId]['price'] * $cart[$menuId]['quantity'];

        Session::put(self::SESSION_KEY, $cart);
    }

    public function update(int $menuId, int $qty): void
    {
        $cart = $this->getItems();

        if (!isset($cart[$menuId])) {
            return;
        }

        if ($qty <= 0) {
            $this->remove($menuId);
            return;
        }

        $cart[$menuId]['quantity'] = $qty;
        $cart[$menuId]['subtotal'] = $cart[$menuId]['price'] * $qty;

        Session::put(self::SESSION_KEY, $cart);
    }

    public function remove(int $menuId): void
    {
        $cart = $this->getItems();
        unset($cart[$menuId]);
        Session::put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }
}
