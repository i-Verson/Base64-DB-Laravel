<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SkipSessionIfNoDB
{
    public function handle(Request $request, Closure $next)
    {
        $db = config('database.connections.'.config('database.default').'.database');

        if (empty($db)) {
            // Temporarily disable session and auth
            app()->instance('middleware.disableSession', true);
        }

        return $next($request);
    }
}
