<?php

use Illuminate\Support\Facades\Route;

if (!function_exists('is_active_route')) {
    function is_active_route($routes, $class = ' active') {
        foreach ($routes as $route) {
            if (Route::is($route) || str_starts_with(Route::currentRouteName(), $route)) {
                return $class;
            }
        }
        return '';
    }
}
