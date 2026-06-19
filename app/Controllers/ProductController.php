<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Cart;
use App\Core\Wishlist;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductController extends Controller
{
    private Product $productModel;

    public function __construct()
    {
        parent::__construct();
        $this->productModel = new Product();
    }

    public function show(string $slug): void
    {
        $product = $this->productModel->findBySlug($slug);
        if (!$product) {
            http_response_code(404);
            $this->view('errors/404', [], 'main');
            return;
        }

        $this->productModel->incrementViews($product['id']);
        $this->trackRecentlyViewed($product['id']);

        $specs = json_decode($product['specifications'] ?? '{}', true) ?: [];

        $this->view('product/show', [
            'title' => $product['name'],
            'product' => $product,
            'images' => $this->productModel->getImages($product['id']),
            'variations' => $this->productModel->getVariations($product['id']),
            'reviews' => $this->productModel->getReviews($product['id']),
            'related' => $this->productModel->getRelated($product['id'], $product['category_id']),
            'questions' => $this->getQuestions($product['id']),
            'frequentlyBought' => $this->getFrequentlyBought($product['id']),
            'specs' => $specs,
            'inWishlist' => Wishlist::has($product['id']),
        ]);
    }

    public function category(string $slug): void
    {
        $categoryModel = new Category();
        $category = $categoryModel->findBySlug($slug);
        if (!$category) {
            http_response_code(404);
            $this->view('errors/404', [], 'main');
            return;
        }

        $page = max(1, (int) $this->input('page', 1));
        $filters = [
            'brand' => $this->input('brand'),
            'min_price' => $this->input('min_price'),
            'max_price' => $this->input('max_price'),
            'in_stock' => $this->input('in_stock'),
            'rating' => $this->input('rating'),
            'sort' => $this->input('sort'),
        ];

        $result = $this->productModel->getByCategorySlug($slug, $page, 24, $filters);
        $brandModel = new Brand();

        $this->view('product/category', [
            'title' => $category['name'],
            'category' => $category,
            'products' => $result['items'],
            'pagination' => $result,
            'brands' => $brandModel->getAll(),
            'filters' => $filters,
        ]);
    }

    public function search(): void
    {
        $query = trim($this->input('q', ''));
        $products = $query ? $this->productModel->search($query, 48) : [];

        $this->view('product/search', [
            'title' => "Search: {$query}",
            'query' => $query,
            'products' => $products,
        ]);
    }

    public function compare(): void
    {
        $ids = $this->session->get('compare', []);
        $products = [];
        if (!empty($ids)) {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $products = $this->db->fetchAll(
                "SELECT p.*, b.name as brand_name FROM products p 
                 LEFT JOIN brands b ON p.brand_id = b.id 
                 WHERE p.id IN ({$placeholders})",
                $ids
            );
        }

        $this->view('product/compare', [
            'title' => 'Compare Products',
            'products' => $products,
        ]);
    }

    private function trackRecentlyViewed(int $productId): void
    {
        $sessionId = session_id();
        $userId = \App\Core\Auth::id();
        $this->db->delete('recently_viewed', 'session_id = ? AND product_id = ?', [$sessionId, $productId]);
        $this->db->insert('recently_viewed', [
            'session_id' => $sessionId,
            'user_id' => $userId,
            'product_id' => $productId,
            'viewed_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function getQuestions(int $productId): array
    {
        return $this->db->fetchAll(
            "SELECT q.*, u.name as user_name FROM product_questions q 
             JOIN users u ON q.user_id = u.id 
             WHERE q.product_id = ? AND q.status = 1 ORDER BY q.created_at DESC LIMIT 10",
            [$productId]
        );
    }

    private function getFrequentlyBought(int $productId): array
    {
        return $this->db->fetchAll(
            "SELECT DISTINCT p.*, b.name as brand_name FROM products p 
             LEFT JOIN brands b ON p.brand_id = b.id 
             JOIN order_items oi ON oi.product_id = p.id 
             WHERE oi.order_id IN (
                SELECT order_id FROM order_items WHERE product_id = ?
             ) AND p.id != ? AND p.status = 1 LIMIT 4",
            [$productId, $productId]
        );
    }
}
