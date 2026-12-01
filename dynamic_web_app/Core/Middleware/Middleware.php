<?php

namespace Core\Middleware;

class Middleware {
    public const MAP = [
        'guest' => Guest::class,
        'auth' => Auth::class
    ];

    public static function reslove($key) {
        if(!$key) {
            return;
        };

        $middleware = static::MAP[$key] ?? false;

        if(!$middleware) {
            throw new \Exception("no matching middleware found ok key '{$key}'.");
        };

        (new $middleware)->handle();
    }
};