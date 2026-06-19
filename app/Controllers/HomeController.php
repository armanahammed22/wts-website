<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Slider;
use App\Models\BlogPost;

class HomeController extends Controller
{
    public function index(): void
    {
        $productModel = new Product();
        $categoryModel = new Category();
        $brandModel = new Brand();
        $sliderModel = new Slider();
        $blogModel = new BlogPost();

        $categories = $categoryModel->getMenuCategories();
        $categoryMap = [];
        foreach ($categories as $cat) {
            $categoryMap[$cat['slug']] = $cat;
        }

        $this->view('home/index', [
            'title' => 'Leading Computer, Laptop & Gadget Shop in Bangladesh',
            'sliders' => $sliderModel->getActive('hero'),
            'featuredCategories' => $categoryModel->getFeatured(8),
            'featuredProducts' => $productModel->getFeatured(12),
            'flashSale' => $productModel->getFlashSale(8),
            'trending' => $productModel->getTrending(12),
            'bestsellers' => $productModel->getBestsellers(12),
            'topBrands' => $brandModel->getFeatured(12),
            'blogPosts' => $blogModel->getPublished(3),
            'reviews' => $this->getCustomerReviews(),
            'categoryProducts' => $this->getCategoryProducts($categoryMap, $productModel),
            'categories' => $categories,
        ]);
    }

    private function getCategoryProducts(array $categoryMap, Product $productModel): array
    {
        $slugs = ['laptop', 'desktop', 'component', 'cctv', 'networking', 'gaming', 'mobile-gadget'];
        $result = [];
        foreach ($slugs as $slug) {
            if (isset($categoryMap[$slug])) {
                $result[$slug] = [
                    'category' => $categoryMap[$slug],
                    'products' => $productModel->getByCategory($categoryMap[$slug]['id'], 8),
                ];
            }
        }
        return $result;
    }

    private function getCustomerReviews(): array
    {
        return $this->db->fetchAll(
            "SELECT r.*, u.name as user_name, p.name as product_name, p.slug as product_slug 
             FROM product_reviews r 
             JOIN users u ON r.user_id = u.id 
             JOIN products p ON r.product_id = p.id 
             WHERE r.status = 'approved' ORDER BY r.created_at DESC LIMIT 6"
        );
    }
}
