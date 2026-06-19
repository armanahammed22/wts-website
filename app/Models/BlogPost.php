<?php

namespace App\Models;

use App\Core\Model;

class BlogPost extends Model
{
    protected string $table = 'blog_posts';

    public function getPublished(int $limit = 6): array
    {
        return $this->db->fetchAll(
            "SELECT bp.*, u.name as author_name FROM blog_posts bp 
             JOIN users u ON bp.author_id = u.id 
             WHERE bp.status = 'published' ORDER BY bp.published_at DESC LIMIT ?",
            [$limit]
        );
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->db->fetch(
            "SELECT bp.*, u.name as author_name FROM blog_posts bp 
             JOIN users u ON bp.author_id = u.id 
             WHERE bp.slug = ? AND bp.status = 'published'",
            [$slug]
        );
    }
}
