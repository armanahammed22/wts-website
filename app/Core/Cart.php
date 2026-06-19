<?php

namespace App\Core;

class Cart
{
    private static function getCart(): array
    {
        return App::getInstance()->session()->get('cart', []);
    }

    private static function saveCart(array $cart): void
    {
        App::getInstance()->session()->set('cart', $cart);
    }

    public static function add(int $productId, int $quantity = 1, ?int $variationId = null): void
    {
        $cart = self::getCart();
        $key = $productId . ($variationId ? "_{$variationId}" : '');

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            $cart[$key] = [
                'product_id' => $productId,
                'variation_id' => $variationId,
                'quantity' => $quantity,
            ];
        }
        self::saveCart($cart);
    }

    public static function update(string $key, int $quantity): void
    {
        $cart = self::getCart();
        if ($quantity <= 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['quantity'] = $quantity;
        }
        self::saveCart($cart);
    }

    public static function remove(string $key): void
    {
        $cart = self::getCart();
        unset($cart[$key]);
        self::saveCart($cart);
    }

    public static function clear(): void
    {
        self::saveCart([]);
    }

    public static function count(): int
    {
        $cart = self::getCart();
        return array_sum(array_column($cart, 'quantity'));
    }

    public static function items(): array
    {
        $cart = self::getCart();
        if (empty($cart)) {
            return [];
        }

        $db = App::getInstance()->db();
        $items = [];

        foreach ($cart as $key => $item) {
            $product = $db->fetch(
                'SELECT p.*, b.name as brand_name FROM products p 
                 LEFT JOIN brands b ON p.brand_id = b.id 
                 WHERE p.id = ? AND p.status = 1',
                [$item['product_id']]
            );
            if (!$product) {
                continue;
            }

            $price = (float) ($product['sale_price'] ?: $product['price']);
            $variation = null;

            if ($item['variation_id']) {
                $variation = $db->fetch(
                    'SELECT * FROM product_variations WHERE id = ? AND product_id = ?',
                    [$item['variation_id'], $item['product_id']]
                );
                if ($variation) {
                    $price = (float) ($variation['sale_price'] ?: $variation['price'] ?: $price);
                }
            }

            $items[$key] = [
                'key' => $key,
                'product' => $product,
                'variation' => $variation,
                'quantity' => $item['quantity'],
                'price' => $price,
                'subtotal' => $price * $item['quantity'],
            ];
        }
        return $items;
    }

    public static function subtotal(): float
    {
        return array_sum(array_column(self::items(), 'subtotal'));
    }

    public static function total(float $shipping = 0, float $discount = 0): float
    {
        return max(0, self::subtotal() + $shipping - $discount);
    }
}
