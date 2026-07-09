<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next , ...$roles): Response
    {
        if(auth()->check()){
            $role = auth()->user()->role;
            $hassAccess = in_array($role , $roles);
            if(!$hassAccess){
                abort(404);
            }
        }
        return $next($request);
    }
}
