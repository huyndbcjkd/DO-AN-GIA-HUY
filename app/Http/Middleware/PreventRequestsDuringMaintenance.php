<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Middleware\HandleCors as Middleware;

class PreventRequestsDuringMaintenance
{
    protected $except = [
        //
    ];

    public function handle($request, Closure $next)
    {
        return $next($request);
    }
}
