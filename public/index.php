<?php

define('BASE_PATH', dirname(__DIR__));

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
require_once BASE_PATH . '/app/Controllers/Admin/AdminControllers.php';

use App\Core\App;

$app = App::getInstance();
$app->run();
