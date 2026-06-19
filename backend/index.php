<?php

define('BASE_PATH', dirname(__DIR__));

if (php_sapi_name() === 'cli-server') {
    $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $file = BASE_PATH . '/public' . $url;
    if ($url !== '/' && is_file($file)) {
        return false;
    }
}

// Allow static frontend on a separate origin to call backend API.
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-CSRF-TOKEN');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = BASE_PATH . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

require_once BASE_PATH . '/app/Helpers/Helper.php';
require_once BASE_PATH . '/app/Helpers/Mailer.php';
require_once BASE_PATH . '/app/Helpers/Sms.php';

use App\Core\App;

$app = App::getInstance();
require BASE_PATH . '/routes/api.php';
$app->router()->dispatch();
