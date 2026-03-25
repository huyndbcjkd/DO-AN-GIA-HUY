<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsCustomer
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->isCustomer()) {
            return $next($request);
        }

        return redirect('/')->with('error', 'Bạn không có quyền truy cập');
    }
}
