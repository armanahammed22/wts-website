<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Order;
use App\Models\User;
use App\Models\Slider;
use App\Models\BlogPost;
use App\Models\Coupon;
use App\Helpers\Helper;

class DashboardController extends Controller
{
    public function index(): void
    {
        $orderModel = new Order();
        $stats = $orderModel->getStats();

        $stats['total_products'] = $this->db->count('products');
        $stats['total_customers'] = $this->db->count('users', "role = 'customer'");
        $stats['low_stock'] = $this->db->count('products', 'stock <= low_stock_threshold AND status = 1');

        $recentOrders = $this->db->fetchAll(
            'SELECT * FROM orders ORDER BY created_at DESC LIMIT 10'
        );

        $this->view('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'stats' => $stats,
            'recentOrders' => $recentOrders,
        ], 'admin');
    }
}

class ProductAdminController extends Controller
{
    public function index(): void
    {
        $page = max(1, (int) $this->input('page', 1));
        $productModel = new Product();
        $products = $productModel->paginate($page, 20);

        $this->view('admin/products/index', [
            'title' => 'Products',
            'products' => $products,
        ], 'admin');
    }

    public function create(): void
    {
        $categoryModel = new Category();
        $brandModel = new Brand();

        $this->view('admin/products/form', [
            'title' => 'Add Product',
            'product' => null,
            'categories' => $categoryModel->all('name ASC'),
            'brands' => $brandModel->getAll(),
        ], 'admin');
    }

    public function store(): void
    {
        $this->requireCsrf();
        $name = Helper::sanitize($this->input('name'));
        $slug = Helper::slug($name);

        $data = [
            'category_id' => (int) $this->input('category_id'),
            'brand_id' => $this->input('brand_id') ?: null,
            'name' => $name,
            'slug' => $slug,
            'sku' => $this->input('sku') ?: Helper::generateSku(),
            'barcode' => $this->input('barcode'),
            'model' => $this->input('model'),
            'short_description' => $this->input('short_description'),
            'description' => $this->input('description'),
            'specifications' => json_encode($this->input('specifications', [])),
            'price' => (float) $this->input('price'),
            'sale_price' => $this->input('sale_price') ?: null,
            'cost_price' => $this->input('cost_price') ?: null,
            'stock' => (int) $this->input('stock', 0),
            'warranty' => $this->input('warranty'),
            'is_featured' => $this->input('is_featured') ? 1 : 0,
            'is_trending' => $this->input('is_trending') ? 1 : 0,
            'is_bestseller' => $this->input('is_bestseller') ? 1 : 0,
            'status' => $this->input('status') ? 1 : 0,
            'meta_title' => $this->input('meta_title'),
            'meta_description' => $this->input('meta_description'),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        if (!empty($_FILES['thumbnail']['name'])) {
            $data['thumbnail'] = Helper::uploadImage($_FILES['thumbnail']);
        }

        $productModel = new Product();
        $productId = $productModel->create($data);

        $this->flash('success', 'Product created.');
        $this->redirect('/admin/products');
    }

    public function edit(string $id): void
    {
        $productModel = new Product();
        $product = $productModel->find((int) $id);
        if (!$product) {
            $this->redirect('/admin/products');
            return;
        }

        $categoryModel = new Category();
        $brandModel = new Brand();

        $this->view('admin/products/form', [
            'title' => 'Edit Product',
            'product' => $product,
            'categories' => $categoryModel->all('name ASC'),
            'brands' => $brandModel->getAll(),
        ], 'admin');
    }

    public function update(string $id): void
    {
        $this->requireCsrf();
        $productModel = new Product();
        $data = [
            'category_id' => (int) $this->input('category_id'),
            'brand_id' => $this->input('brand_id') ?: null,
            'name' => Helper::sanitize($this->input('name')),
            'price' => (float) $this->input('price'),
            'sale_price' => $this->input('sale_price') ?: null,
            'stock' => (int) $this->input('stock', 0),
            'status' => $this->input('status') ? 1 : 0,
            'is_featured' => $this->input('is_featured') ? 1 : 0,
            'description' => $this->input('description'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if (!empty($_FILES['thumbnail']['name'])) {
            $data['thumbnail'] = Helper::uploadImage($_FILES['thumbnail']);
        }

        $productModel->update((int) $id, $data);
        $this->flash('success', 'Product updated.');
        $this->redirect('/admin/products');
    }

    public function delete(string $id): void
    {
        $this->requireCsrf();
        $productModel = new Product();
        $productModel->update((int) $id, ['status' => 0]);
        $this->flash('success', 'Product deleted.');
        $this->redirect('/admin/products');
    }
}

class OrderAdminController extends Controller
{
    public function index(): void
    {
        $page = max(1, (int) $this->input('page', 1));
        $status = $this->input('status');
        $where = '1=1';
        $params = [];
        if ($status) {
            $where = 'status = ?';
            $params = [$status];
        }

        $orderModel = new Order();
        $orders = $orderModel->paginate($page, 20, $where, $params, 'created_at DESC');

        $this->view('admin/orders/index', [
            'title' => 'Orders',
            'orders' => $orders,
            'currentStatus' => $status,
        ], 'admin');
    }

    public function show(string $id): void
    {
        $orderModel = new Order();
        $order = $orderModel->find((int) $id);

        $this->view('admin/orders/show', [
            'title' => "Order #{$order['order_number']}",
            'order' => $order,
            'items' => $orderModel->getItems($order['id']),
        ], 'admin');
    }

    public function updateStatus(): void
    {
        $this->requireCsrf();
        $id = (int) $this->input('order_id');
        $status = $this->input('status');
        $tracking = $this->input('tracking_number');

        $this->db->update('orders', [
            'status' => $status,
            'tracking_number' => $tracking,
        ], 'id = ?', [$id]);

        $this->flash('success', 'Order status updated.');
        $this->redirect("/admin/orders/{$id}");
    }
}

class CategoryAdminController extends Controller
{
    public function index(): void
    {
        $categories = $this->db->fetchAll(
            'SELECT c.*, p.name as parent_name FROM categories c 
             LEFT JOIN categories p ON c.parent_id = p.id ORDER BY c.sort_order'
        );
        $this->view('admin/categories/index', ['title' => 'Categories', 'categories' => $categories], 'admin');
    }

    public function store(): void
    {
        $this->requireCsrf();
        $name = Helper::sanitize($this->input('name'));
        $this->db->insert('categories', [
            'parent_id' => $this->input('parent_id') ?: null,
            'name' => $name,
            'slug' => Helper::slug($name),
            'sort_order' => (int) $this->input('sort_order', 0),
            'is_featured' => $this->input('is_featured') ? 1 : 0,
            'show_in_menu' => $this->input('show_in_menu') ? 1 : 0,
            'status' => 1,
        ]);
        \App\Core\Cache::forget('menu_categories');
        $this->flash('success', 'Category created.');
        $this->redirect('/admin/categories');
    }
}

class CouponAdminController extends Controller
{
    public function index(): void
    {
        $couponModel = new Coupon();
        $coupons = $couponModel->all('created_at DESC');
        $this->view('admin/coupons/index', ['title' => 'Coupons', 'coupons' => $coupons], 'admin');
    }

    public function store(): void
    {
        $this->requireCsrf();
        $couponModel = new Coupon();
        $couponModel->create([
            'code' => strtoupper($this->input('code')),
            'type' => $this->input('type'),
            'value' => (float) $this->input('value'),
            'min_order_amount' => (float) $this->input('min_order_amount', 0),
            'usage_limit' => $this->input('usage_limit') ?: null,
            'expires_at' => $this->input('expires_at') ?: null,
            'status' => 1,
        ]);
        $this->flash('success', 'Coupon created.');
        $this->redirect('/admin/coupons');
    }
}

class SliderAdminController extends Controller
{
    public function index(): void
    {
        $sliderModel = new Slider();
        $sliders = $sliderModel->all('sort_order ASC');
        $this->view('admin/sliders/index', ['title' => 'Sliders', 'sliders' => $sliders], 'admin');
    }

    public function store(): void
    {
        $this->requireCsrf();
        $data = [
            'title' => $this->input('title'),
            'subtitle' => $this->input('subtitle'),
            'link' => $this->input('link'),
            'button_text' => $this->input('button_text'),
            'sort_order' => (int) $this->input('sort_order', 0),
            'position' => $this->input('position', 'hero'),
            'status' => 1,
        ];
        if (!empty($_FILES['image']['name'])) {
            $data['image'] = Helper::uploadImage($_FILES['image'], 'sliders');
        }
        $sliderModel = new Slider();
        $sliderModel->create($data);
        $this->flash('success', 'Slider created.');
        $this->redirect('/admin/sliders');
    }
}

class CustomerAdminController extends Controller
{
    public function index(): void
    {
        $page = max(1, (int) $this->input('page', 1));
        $userModel = new User();
        $customers = $userModel->paginate($page, 20, "role = 'customer'", [], 'created_at DESC');
        $this->view('admin/customers/index', ['title' => 'Customers', 'customers' => $customers], 'admin');
    }
}

class BrandAdminController extends Controller
{
    public function index(): void
    {
        $brandModel = new Brand();
        $brands = $brandModel->all('name ASC');
        $this->view('admin/brands/index', ['title' => 'Brands', 'brands' => $brands], 'admin');
    }

    public function store(): void
    {
        $this->requireCsrf();
        $name = Helper::sanitize($this->input('name'));
        $brandModel = new Brand();
        $data = [
            'name' => $name,
            'slug' => Helper::slug($name),
            'is_featured' => $this->input('is_featured') ? 1 : 0,
            'status' => 1,
        ];
        if (!empty($_FILES['logo']['name'])) {
            $data['logo'] = Helper::uploadImage($_FILES['logo'], 'brands');
        }
        $brandModel->create($data);
        $this->flash('success', 'Brand created.');
        $this->redirect('/admin/brands');
    }
}

class BlogAdminController extends Controller
{
    public function index(): void
    {
        $blogModel = new BlogPost();
        $posts = $blogModel->all('created_at DESC');
        $this->view('admin/blog/index', ['title' => 'Blog Posts', 'posts' => $posts], 'admin');
    }
}

class TicketAdminController extends Controller
{
    public function index(): void
    {
        $tickets = $this->db->fetchAll(
            "SELECT t.*, u.name as user_name FROM support_tickets t 
             JOIN users u ON t.user_id = u.id ORDER BY t.created_at DESC"
        );
        $this->view('admin/tickets/index', ['title' => 'Support Tickets', 'tickets' => $tickets], 'admin');
    }

    public function reply(): void
    {
        $this->requireCsrf();
        $ticketId = (int) $this->input('ticket_id');
        $this->db->insert('ticket_messages', [
            'ticket_id' => $ticketId,
            'user_id' => \App\Core\Auth::id(),
            'message' => Helper::sanitize($this->input('message')),
            'is_staff' => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $this->db->update('support_tickets', ['status' => 'in_progress'], 'id = ?', [$ticketId]);
        $this->flash('success', 'Reply sent.');
        $this->redirect('/admin/tickets');
    }
}

class SettingsAdminController extends Controller
{
    public function index(): void
    {
        $settings = $this->db->fetchAll('SELECT * FROM settings ORDER BY setting_group, setting_key');
        $grouped = [];
        foreach ($settings as $s) {
            $grouped[$s['setting_group']][] = $s;
        }
        $this->view('admin/settings/index', ['title' => 'Settings', 'settings' => $grouped], 'admin');
    }

    public function update(): void
    {
        $this->requireCsrf();
        foreach ($_POST['settings'] ?? [] as $key => $value) {
            $this->db->query(
                'UPDATE settings SET setting_value = ? WHERE setting_key = ?',
                [$value, $key]
            );
        }
        \App\Core\Cache::flush();
        $this->flash('success', 'Settings updated.');
        $this->redirect('/admin/settings');
    }
}
