<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TestMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // 🔹 Example logic: sirf Monday allow
        $day = now()->format('l'); // Monday, Tuesday...
        if ($day != 'Friday') {
            abort(403, 'This route is only accessible on Monday!');
        }

        return $next($request);
    }
}
