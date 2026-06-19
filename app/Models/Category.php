<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Cache;

class Category extends Model
{
    protected string $table = 'categories';

    public function getMenuCategories(): array
    {
        $cached = Cache::get('menu_categories');
        if ($cached) return $cached;

        $parents = $this->db->fetchAll(
            'SELECT * FROM categories WHERE parent_id IS NULL AND show_in_menu = 1 AND status = 1 ORDER BY sort_order'
        );
        foreach ($parents as &$parent) {
            $parent['children'] = $this->db->fetchAll(
                'SELECT * FROM categories WHERE parent_id = ? AND status = 1 ORDER BY sort_order',
                [$parent['id']]
            );
        }
        Cache::set('menu_categories', $parents, 3600);
        return $parents;
    }

    public function getFeatured(int $limit = 8): array
    {
        return $this->db->fetchAll(
            'SELECT * FROM categories WHERE is_featured = 1 AND status = 1 ORDER BY sort_order LIMIT ?',
            [$limit]
        );
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->findBy('slug', $slug);
    }
}
