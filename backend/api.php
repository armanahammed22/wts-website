<?php
// Backend API - Get Featured Products
// Routes to fetch product data

require_once __DIR__ . '/../app/Core/App.php';

// Set CORS headers for localhost:3000
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Get the request path
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = str_replace('/api', '', $path);

try {
    // Route: GET /api/products
    if ($path === '/products' && $method === 'GET') {
        $limit = $_GET['limit'] ?? 6;
        $featured = $_GET['featured'] ?? 1;
        
        $query = "SELECT id, name, slug, price, sale_price, short_description FROM products WHERE status = 1";
        if ($featured) {
            $query .= " AND is_featured = 1";
        }
        $query .= " LIMIT " . intval($limit);
        
        $pdo = new PDO(
            'mysql:host=' . getenv('DB_HOST') . ':' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE') . ';charset=utf8mb4',
            getenv('DB_USERNAME'),
            getenv('DB_PASSWORD')
        );
        
        $stmt = $pdo->query($query);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'products' => $products
        ]);
        exit;
    }
    
    // Route: GET /api/categories
    if ($path === '/categories' && $method === 'GET') {
        $parent_only = $_GET['parent'] ?? 0;
        
        $query = "SELECT id, name, slug, icon FROM categories WHERE status = 1";
        if ($parent_only) {
            $query .= " AND parent_id IS NULL";
        }
        $query .= " ORDER BY sort_order ASC LIMIT 9";
        
        $pdo = new PDO(
            'mysql:host=' . getenv('DB_HOST') . ':' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE') . ';charset=utf8mb4',
            getenv('DB_USERNAME'),
            getenv('DB_PASSWORD')
        );
        
        $stmt = $pdo->query($query);
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'categories' => $categories
        ]);
        exit;
    }
    
    // Route not found
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'API endpoint not found'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
