<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index(): void
    {
        $blogModel = new BlogPost();
        $page = max(1, (int) $this->input('page', 1));
        $posts = $blogModel->paginate($page, 12, "status = 'published'", [], 'published_at DESC');

        $this->view('blog/index', [
            'title' => 'Blog',
            'posts' => $posts,
        ]);
    }

    public function show(string $slug): void
    {
        $blogModel = new BlogPost();
        $post = $blogModel->findBySlug($slug);
        if (!$post) {
            http_response_code(404);
            $this->view('errors/404', [], 'main');
            return;
        }

        $this->db->query('UPDATE blog_posts SET view_count = view_count + 1 WHERE id = ?', [$post['id']]);

        $this->view('blog/show', [
            'title' => $post['title'],
            'post' => $post,
        ]);
    }
}
