<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Cache;

class Product extends Model
{
    protected string $table = 'products';

    public function getFeatured(int $limit = 12): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, b.name as brand_name, c.name as category_name 
             FROM products p 
             LEFT JOIN brands b ON p.brand_id = b.id 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE p.status = 1 AND p.is_featured = 1 
             ORDER BY p.created_at DESC LIMIT ?",
            [$limit]
        );
    }

    public function getTrending(int $limit = 12): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, b.name as brand_name FROM products p 
             LEFT JOIN brands b ON p.brand_id = b.id 
             WHERE p.status = 1 AND p.is_trending = 1 
             ORDER BY p.view_count DESC LIMIT ?",
            [$limit]
        );
    }

    public function getBestsellers(int $limit = 12): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, b.name as brand_name FROM products p 
             LEFT JOIN brands b ON p.brand_id = b.id 
             WHERE p.status = 1 AND p.is_bestseller = 1 
             ORDER BY p.sold_count DESC LIMIT ?",
            [$limit]
        );
    }

    public function getFlashSale(int $limit = 8): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, b.name as brand_name FROM products p 
             LEFT JOIN brands b ON p.brand_id = b.id 
             WHERE p.status = 1 AND p.is_flash_sale = 1 
             AND (p.flash_sale_end IS NULL OR p.flash_sale_end > NOW())
             ORDER BY p.sale_price ASC LIMIT ?",
            [$limit]
        );
    }

    public function getByCategory(int $categoryId, int $limit = 12): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, b.name as brand_name FROM products p 
             LEFT JOIN brands b ON p.brand_id = b.id 
             WHERE p.status = 1 AND p.category_id = ? 
             ORDER BY p.created_at DESC LIMIT ?",
            [$categoryId, $limit]
        );
    }

    public function getByCategorySlug(string $slug, int $page = 1, int $perPage = 24, array $filters = []): array
    {
        $category = $this->db->fetch('SELECT id FROM categories WHERE slug = ?', [$slug]);
        if (!$category) return ['items' => [], 'total' => 0, 'page' => $page, 'total_pages' => 0];

        $where = ['p.status = 1'];
        $params = [];

        $catIds = $this->getCategoryTreeIds($category['id']);
        $placeholders = implode(',', array_fill(0, count($catIds), '?'));
        $where[] = "p.category_id IN ({$placeholders})";
        $params = array_merge($params, $catIds);

        if (!empty($filters['brand'])) {
            $where[] = 'p.brand_id = ?';
            $params[] = $filters['brand'];
        }
        if (!empty($filters['min_price'])) {
            $where[] = 'COALESCE(p.sale_price, p.price) >= ?';
            $params[] = $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where[] = 'COALESCE(p.sale_price, p.price) <= ?';
            $params[] = $filters['max_price'];
        }
        if (!empty($filters['in_stock'])) {
            $where[] = 'p.stock > 0';
        }
        if (!empty($filters['rating'])) {
            $where[] = 'p.rating_avg >= ?';
            $params[] = $filters['rating'];
        }

        $whereStr = implode(' AND ', $where);
        $orderBy = match ($filters['sort'] ?? '') {
            'price_asc' => 'COALESCE(p.sale_price, p.price) ASC',
            'price_desc' => 'COALESCE(p.sale_price, p.price) DESC',
            'rating' => 'p.rating_avg DESC',
            'popular' => 'p.sold_count DESC',
            default => 'p.created_at DESC',
        };

        $offset = ($page - 1) * $perPage;
        $total = $this->db->fetch(
            "SELECT COUNT(*) as cnt FROM products p WHERE {$whereStr}",
            $params
        )['cnt'];

        $items = $this->db->fetchAll(
            "SELECT p.*, b.name as brand_name FROM products p 
             LEFT JOIN brands b ON p.brand_id = b.id 
             WHERE {$whereStr} ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        return [
            'items' => $items,
            'total' => (int) $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ];
    }

    private function getCategoryTreeIds(int $categoryId): array
    {
        $ids = [$categoryId];
        $children = $this->db->fetchAll('SELECT id FROM categories WHERE parent_id = ?', [$categoryId]);
        foreach ($children as $child) {
            $ids = array_merge($ids, $this->getCategoryTreeIds($child['id']));
        }
        return $ids;
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->db->fetch(
            "SELECT p.*, b.name as brand_name, b.slug as brand_slug, c.name as category_name, c.slug as category_slug 
             FROM products p 
             LEFT JOIN brands b ON p.brand_id = b.id 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE p.slug = ? AND p.status = 1",
            [$slug]
        );
    }

    public function getImages(int $productId): array
    {
        return $this->db->fetchAll(
            'SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order, is_primary DESC',
            [$productId]
        );
    }

    public function getVariations(int $productId): array
    {
        return $this->db->fetchAll(
            'SELECT * FROM product_variations WHERE product_id = ? AND status = 1',
            [$productId]
        );
    }

    public function getReviews(int $productId, int $limit = 10): array
    {
        return $this->db->fetchAll(
            "SELECT r.*, u.name as user_name FROM product_reviews r 
             JOIN users u ON r.user_id = u.id 
             WHERE r.product_id = ? AND r.status = 'approved' 
             ORDER BY r.created_at DESC LIMIT ?",
            [$productId, $limit]
        );
    }

    public function getRelated(int $productId, int $categoryId, int $limit = 8): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, b.name as brand_name FROM products p 
             LEFT JOIN brands b ON p.brand_id = b.id 
             WHERE p.category_id = ? AND p.id != ? AND p.status = 1 
             ORDER BY RAND() LIMIT ?",
            [$categoryId, $productId, $limit]
        );
    }

    public function search(string $query, int $limit = 20): array
    {
        $term = '%' . $query . '%';
        return $this->db->fetchAll(
            "SELECT p.*, b.name as brand_name FROM products p 
             LEFT JOIN brands b ON p.brand_id = b.id 
             WHERE p.status = 1 AND (p.name LIKE ? OR p.sku LIKE ? OR p.short_description LIKE ?) 
             ORDER BY p.sold_count DESC LIMIT ?",
            [$term, $term, $term, $limit]
        );
    }

    public function incrementViews(int $id): void
    {
        $this->db->query('UPDATE products SET view_count = view_count + 1 WHERE id = ?', [$id]);
    }
}
