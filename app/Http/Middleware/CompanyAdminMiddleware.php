<?php

namespace App\Http\Middleware;

use Closure;

class CompanyAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (\Auth::user()->getRole() != 'CompanyAdmin') {
            return redirect(404);
        }
        return $next($request);
    }
}
