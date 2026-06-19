<?php

namespace App\Models;

use App\Core\Model;

class Brand extends Model
{
    protected string $table = 'brands';

    public function getFeatured(int $limit = 12): array
    {
        return $this->db->fetchAll(
            'SELECT * FROM brands WHERE is_featured = 1 AND status = 1 ORDER BY sort_order LIMIT ?',
            [$limit]
        );
    }

    public function getAll(): array
    {
        return $this->db->fetchAll('SELECT * FROM brands WHERE status = 1 ORDER BY name');
    }
}
