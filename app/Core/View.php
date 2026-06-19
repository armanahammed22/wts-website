<?php

namespace App\Core;

class View
{
    public static function render(string $view, array $data = [], string $layout = 'main'): void
    {
        $app = App::getInstance();
        $data['app'] = $app->config('app');
        $data['csrf_token'] = $app->session()->get('csrf_token');
        $data['user'] = Auth::user();
        $data['cart_count'] = Cart::count();
        $data['wishlist_count'] = Wishlist::count();

        extract($data);

        ob_start();
        $viewFile = BASE_PATH . "/app/Views/{$view}.php";
        if (!file_exists($viewFile)) {
            die("View not found: {$view}");
        }
        require $viewFile;
        $content = ob_get_clean();

        if ($layout) {
            $layoutFile = BASE_PATH . "/app/Views/layouts/{$layout}.php";
            if (file_exists($layoutFile)) {
                require $layoutFile;
                return;
            }
        }
        echo $content;
    }

    public static function partial(string $partial, array $data = []): void
    {
        extract($data);
        $file = BASE_PATH . "/app/Views/partials/{$partial}.php";
        if (file_exists($file)) {
            require $file;
        }
    }

    public static function escape(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }

    public static function formatPrice(float $price): string
    {
        $symbol = App::getInstance()->config('app.currency_symbol');
        return $symbol . number_format($price, 0);
    }
}
