<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    private const SESSION_KEY = 'cart';

    /** @return array<int, array{quantity: int, price: float}> */
    public function getItems(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }

    public function add(int $productId, int $quantity = 1): bool
    {
        $product = Product::find($productId);
        if (! $product || $product->status !== 'active' || $product->stock < 1) {
            return false;
        }

        $items = $this->getItems();
        $current = $items[$productId]['quantity'] ?? 0;
        $newQty = min((int) $product->stock, max(0, $current + $quantity));
        $price = (float) $product->price;

        if ($newQty <= 0) {
            unset($items[$productId]);
        } else {
            $items[$productId] = [
                'quantity' => $newQty,
                'price' => $price,
            ];
        }

        Session::put(self::SESSION_KEY, $items);

        return true;
    }

    public function remove(int $productId): void
    {
        $items = $this->getItems();
        unset($items[$productId]);
        Session::put(self::SESSION_KEY, $items);
    }

    public function updateQuantity(int $productId, int $quantity): bool
    {
        $product = Product::find($productId);
        if (! $product || $product->status !== 'active') {
            return false;
        }

        $items = $this->getItems();
        if ($quantity <= 0) {
            unset($items[$productId]);
        } else {
            $maxQty = max(0, (int) $product->stock);
            $quantity = min($quantity, $maxQty);
            $items[$productId] = [
                'quantity' => $quantity,
                'price' => (float) $product->price,
            ];
        }

        Session::put(self::SESSION_KEY, $items);

        return true;
    }

    public function getCount(): int
    {
        $items = $this->getItems();
        return (int) array_sum(array_column($items, 'quantity'));
    }

    public function getTotal(): float
    {
        $items = $this->getItems();
        $total = 0.0;
        foreach ($items as $item) {
            $total += $item['quantity'] * $item['price'];
        }
        return round($total, 2);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }
}
