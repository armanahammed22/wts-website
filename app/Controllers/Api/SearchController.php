<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;

class SearchController extends Controller
{
    public function live(): void
    {
        $query = trim($this->input('q', ''));
        if (strlen($query) < 2) {
            $this->json(['products' => [], 'categories' => []]);
            return;
        }

        $productModel = new Product();
        $products = $productModel->search($query, 8);

        $categories = $this->db->fetchAll(
            "SELECT id, name, slug, icon FROM categories WHERE name LIKE ? AND status = 1 LIMIT 5",
            ['%' . $query . '%']
        );

        $results = array_map(function ($p) {
            return [
                'id' => $p['id'],
                'name' => $p['name'],
                'slug' => $p['slug'],
                'price' => $p['sale_price'] ?: $p['price'],
                'thumbnail' => $p['thumbnail'],
                'brand_name' => $p['brand_name'] ?? '',
            ];
        }, $products);

        $this->json(['products' => $results, 'categories' => $categories]);
    }

    public function quickView(string $id): void
    {
        $productModel = new Product();
        $product = $productModel->find((int) $id);
        if (!$product) {
            $this->json(['error' => 'Not found'], 404);
            return;
        }

        $this->json([
            'product' => $product,
            'images' => $productModel->getImages($product['id']),
        ]);
    }

    public function products(): void
    {
        $limit = (int) ($this->input('limit') ?? 6);
        $featured = (int) ($this->input('featured') ?? 1);
        
        $where = "p.status = 1";
        if ($featured) {
            $where .= " AND p.is_featured = 1";
        }
        
        $products = $this->db->fetchAll(
            "SELECT p.id, p.name, p.slug, p.price, p.sale_price, p.short_description, p.thumbnail, b.name as brand_name, c.slug as category_slug FROM products p LEFT JOIN brands b ON p.brand_id = b.id LEFT JOIN categories c ON p.category_id = c.id WHERE {$where} LIMIT ?",
            [$limit]
        );
        
        $this->json(['success' => true, 'products' => $products]);
    }

    public function categories(): void
    {
        $parent_only = (int) ($this->input('parent') ?? 0);
        
        $where = "status = 1";
        if ($parent_only) {
            $where .= " AND parent_id IS NULL";
        }
        
        $categories = $this->db->fetchAll(
            "SELECT id, name, slug, icon FROM categories WHERE $where ORDER BY sort_order ASC LIMIT 9"
        );
        
        $this->json(['success' => true, 'categories' => $categories]);
    }
}
