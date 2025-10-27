<?php

namespace App\Http\Middleware;

use Closure;

class HRAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if(!in_array(\Auth::user()->getRole(),['HRAdmin','CompanyAdmin'])){
            return redirect(404);
        }
        return $next($request);
    }
}
