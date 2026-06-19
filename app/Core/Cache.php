<?php

namespace App\Core;

class Cache
{
    private static function cachePath(string $key): string
    {
        return BASE_PATH . '/storage/cache/' . md5($key) . '.cache';
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        if (!App::getInstance()->config('app.cache_enabled')) {
            return $default;
        }
        $file = self::cachePath($key);
        if (!file_exists($file)) {
            return $default;
        }
        $data = unserialize(file_get_contents($file));
        if ($data['expires'] < time()) {
            unlink($file);
            return $default;
        }
        return $data['value'];
    }

    public static function set(string $key, mixed $value, ?int $ttl = null): void
    {
        if (!App::getInstance()->config('app.cache_enabled')) {
            return;
        }
        $ttl = $ttl ?? App::getInstance()->config('app.cache_ttl');
        $data = [
            'expires' => time() + $ttl,
            'value' => $value,
        ];
        file_put_contents(self::cachePath($key), serialize($data), LOCK_EX);
    }

    public static function forget(string $key): void
    {
        $file = self::cachePath($key);
        if (file_exists($file)) {
            unlink($file);
        }
    }

    public static function flush(): void
    {
        $files = glob(BASE_PATH . '/storage/cache/*.cache');
        foreach ($files as $file) {
            unlink($file);
        }
    }
}
