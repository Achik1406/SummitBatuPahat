<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        file_put_contents(storage_path('logs/middleware.log'), 'AdminMiddleware triggered at '.now()."\n", FILE_APPEND);

        if (Auth::check() && Auth::user()->is_admin) {
            return $next($request);
        }

        return redirect()->route('admin.login.form');
    }
}
