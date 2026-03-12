<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo($request)
    {
        if (!$request->expectsJson()) {
            $guards = func_get_args()[2] ?? [];

            foreach ($guards as $guard) {
                if ($guard === 'penulis') {
                    return route('penulis.login');
                }
                if ($guard === 'web') {
                    return route('penulis.login'); // Form login tunggal
                }
            }

            if ($request->is('admin/*')) {
                return route('penulis.login'); // Form login tunggal
            }
            if ($request->is('penulis/*')) {
                return route('penulis.login');
            }

            return route('penulis.login'); // Default
        }
    }
}