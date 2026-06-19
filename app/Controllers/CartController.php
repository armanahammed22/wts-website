<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Cart;
use App\Core\Wishlist;

class CartController extends Controller
{
    public function index(): void
    {
        $this->view('cart/index', [
            'title' => 'Shopping Cart',
            'items' => Cart::items(),
            'subtotal' => Cart::subtotal(),
        ]);
    }

    public function add(): void
    {
        $this->requireCsrf();
        $productId = (int) $this->input('product_id');
        $quantity = max(1, (int) $this->input('quantity', 1));
        $variationId = $this->input('variation_id') ? (int) $this->input('variation_id') : null;

        Cart::add($productId, $quantity, $variationId);

        if ($this->input('ajax')) {
            $this->json(['success' => true, 'cart_count' => Cart::count()]);
        }
        $this->flash('success', 'Product added to cart.');
        $this->back();
    }

    public function update(): void
    {
        $this->requireCsrf();
        $key = $this->input('key');
        $quantity = (int) $this->input('quantity');
        Cart::update($key, $quantity);

        if ($this->input('ajax')) {
            $this->json([
                'success' => true,
                'cart_count' => Cart::count(),
                'subtotal' => Cart::subtotal(),
                'items' => Cart::items(),
            ]);
        }
        $this->redirect('/cart');
    }

    public function remove(): void
    {
        $this->requireCsrf();
        Cart::remove($this->input('key'));

        if ($this->input('ajax')) {
            $this->json(['success' => true, 'cart_count' => Cart::count()]);
        }
        $this->redirect('/cart');
    }

    public function wishlistAdd(): void
    {
        $this->requireCsrf();
        Wishlist::add((int) $this->input('product_id'));

        if ($this->input('ajax')) {
            $this->json(['success' => true, 'wishlist_count' => Wishlist::count()]);
        }
        $this->flash('success', 'Added to wishlist.');
        $this->back();
    }

    public function wishlistRemove(): void
    {
        $this->requireCsrf();
        Wishlist::remove((int) $this->input('product_id'));
        $this->redirect('/account/wishlist');
    }

    public function compareAdd(): void
    {
        $compare = $this->session->get('compare', []);
        $productId = (int) $this->input('product_id');
        if (!in_array($productId, $compare) && count($compare) < 4) {
            $compare[] = $productId;
            $this->session->set('compare', $compare);
        }

        if ($this->input('ajax')) {
            $this->json(['success' => true, 'compare_count' => count($compare)]);
        }
        $this->back();
    }
}
