<?php

use Illuminate\Support\Facades\Route;

Route::get('/phpinfo', function () {
    phpinfo();
});

Route::get('/test-gd', function () {
    return [
        'gd'   => extension_loaded('gd'),
        'jpeg' => function_exists('imagecreatefromjpeg'),
    ];
});

Route::get('/', function () {
    return view('welcome');
});
