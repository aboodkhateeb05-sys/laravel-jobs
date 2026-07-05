<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Onlyme
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(auth()->check()){
            if(auth()->user()->email === 'tuty@gmail.com'){
                return $next($request);
            }
            return response(['message' => 'access is not proper' ] , 403 );
        }
        return response(['message' => 'you dont have access' ] , 401 );
    }
}
