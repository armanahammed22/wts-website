<?php

namespace App\Core;

class Wishlist
{
    public static function add(int $productId): void
    {
        $session = App::getInstance()->session();
        $wishlist = $session->get('wishlist', []);

        if (!in_array($productId, $wishlist)) {
            $wishlist[] = $productId;
            $session->set('wishlist', $wishlist);
        }

        if (Auth::check()) {
            $db = App::getInstance()->db();
            $exists = $db->fetch(
                'SELECT id FROM wishlists WHERE user_id = ? AND product_id = ?',
                [Auth::id(), $productId]
            );
            if (!$exists) {
                $db->insert('wishlists', [
                    'user_id' => Auth::id(),
                    'product_id' => $productId,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    public static function remove(int $productId): void
    {
        $session = App::getInstance()->session();
        $wishlist = $session->get('wishlist', []);
        $wishlist = array_values(array_filter($wishlist, fn($id) => $id != $productId));
        $session->set('wishlist', $wishlist);

        if (Auth::check()) {
            App::getInstance()->db()->delete(
                'wishlists',
                'user_id = ? AND product_id = ?',
                [Auth::id(), $productId]
            );
        }
    }

    public static function has(int $productId): bool
    {
        $wishlist = App::getInstance()->session()->get('wishlist', []);
        return in_array($productId, $wishlist);
    }

    public static function count(): int
    {
        return count(App::getInstance()->session()->get('wishlist', []));
    }

    public static function items(): array
    {
        $wishlist = App::getInstance()->session()->get('wishlist', []);
        if (empty($wishlist)) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($wishlist), '?'));
        return App::getInstance()->db()->fetchAll(
            "SELECT p.*, b.name as brand_name FROM products p 
             LEFT JOIN brands b ON p.brand_id = b.id 
             WHERE p.id IN ({$placeholders}) AND p.status = 1",
            $wishlist
        );
    }
}
