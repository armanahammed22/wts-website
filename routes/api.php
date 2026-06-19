<?php

use App\Core\App;

$router = App::getInstance()->router();

$router->get('/api/search', ['Api\SearchController', 'live']);
$router->get('/api/product/{id}/quick-view', ['Api\SearchController', 'quickView']);
$router->get('/api/products', ['Api\SearchController', 'products']);
$router->get('/api/categories', ['Api\SearchController', 'categories']);
