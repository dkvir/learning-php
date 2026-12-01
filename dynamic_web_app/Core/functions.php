<?php

use Core\Response;
use Core\Session;

function dd($value) {
    echo "<pre>";
    var_dump($value);
    echo "</pre>";

    die();
}

function urlIs($value) {
    return $_SERVER['REQUEST_URI'] === $value;
};

function abort($status = Response::NOT_FOUND, $message = 'Page Not Found') {
        http_response_code($status);

        echo $message;

        die();
};

function authorize($condition, $status = Response::FORBIDDEN) {
    if(! $condition) {
        abort($status, "Not Authorized");
    }
};

function base_path($path) {
    return BASE_PATH . $path;
};

function view($path, $attributes = []) {
    extract($attributes);

    require base_path('views/' . $path);
};

function redirect($path) {
    header("location: {$path}");
    exit();
}

function old($key, $default = '') {
    return Session::get('old')[$key] ?? $default;
}