<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IndonesianFormValidation
{
    public function handle(Request $request, Closure $next)
    {
        if (\App\Support\FormFailure::handles($request)) {
            app()->setLocale('id');
        }

        return $next($request);
    }
}
