<?php

namespace App\Core;

class App
{
    private static ?App $instance = null;
    private array $config = [];
    private ?Database $db = null;
    private ?Session $session = null;
    private ?Router $router = null;

    private function __construct()
    {
        $this->loadEnv();
        $this->config['app'] = require BASE_PATH . '/config/app.php';
        $this->config['database'] = require BASE_PATH . '/config/database.php';
        $this->config['payment'] = require BASE_PATH . '/config/payment.php';

        date_default_timezone_set($this->config['app']['timezone']);
        $this->session = new Session();
    }

    public static function getInstance(): App
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function loadEnv(): void
    {
        $envFile = BASE_PATH . '/.env';
        if (!file_exists($envFile)) {
            return;
        }
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (str_starts_with(trim($line), '#')) {
                continue;
            }
            if (strpos($line, '=') !== false) {
                [$key, $value] = explode('=', $line, 2);
                putenv(trim($key) . '=' . trim($value));
            }
        }
    }

    public function config(string $key, mixed $default = null): mixed
    {
        $keys = explode('.', $key);
        $value = $this->config;
        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $default;
            }
            $value = $value[$k];
        }
        return $value;
    }

    public function db(): Database
    {
        if ($this->db === null) {
            $this->db = new Database($this->config['database']);
        }
        return $this->db;
    }

    public function session(): Session
    {
        return $this->session;
    }

    public function router(): Router
    {
        if ($this->router === null) {
            $this->router = new Router();
        }
        return $this->router;
    }

    public function run(): void
    {
        require BASE_PATH . '/routes/web.php';
        require BASE_PATH . '/routes/admin.php';
        require BASE_PATH . '/routes/api.php';
        $this->router->dispatch();
    }
}
