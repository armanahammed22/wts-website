<?php

namespace App\Controllers;

use App\Core\Controller;

class PageController extends Controller
{
    public function newsletter(): void
    {
        $this->requireCsrf();
        $email = filter_var($this->input('email'), FILTER_VALIDATE_EMAIL);
        if ($email) {
            $exists = $this->db->fetch('SELECT id FROM newsletter_subscribers WHERE email = ?', [$email]);
            if (!$exists) {
                $this->db->insert('newsletter_subscribers', [
                    'email' => $email,
                    'subscribed_at' => date('Y-m-d H:i:s'),
                ]);
            }
            if ($this->input('ajax')) {
                $this->json(['success' => true]);
                return;
            }
            $this->flash('success', 'Subscribed successfully!');
        }
        $this->back();
    }

    public function sitemap(): void
    {
        header('Content-Type: application/xml');
        $products = $this->db->fetchAll('SELECT slug, updated_at FROM products WHERE status = 1');
        $categories = $this->db->fetchAll('SELECT slug FROM categories WHERE status = 1');
        $posts = $this->db->fetchAll("SELECT slug, updated_at FROM blog_posts WHERE status = 'published'");
        $baseUrl = rtrim($this->app->config('app.url'), '/');

        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        echo "<url><loc>{$baseUrl}/</loc><priority>1.0</priority></url>";
        foreach ($categories as $cat) {
            echo "<url><loc>{$baseUrl}/category/{$cat['slug']}</loc><priority>0.8</priority></url>";
        }
        foreach ($products as $p) {
            $date = date('Y-m-d', strtotime($p['updated_at']));
            echo "<url><loc>{$baseUrl}/product/{$p['slug']}</loc><lastmod>{$date}</lastmod><priority>0.7</priority></url>";
        }
        foreach ($posts as $post) {
            echo "<url><loc>{$baseUrl}/blog/{$post['slug']}</loc><priority>0.6</priority></url>";
        }
        echo '</urlset>';
        exit;
    }
}
