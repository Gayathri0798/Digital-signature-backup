<?php

namespace App\Http\Middleware;

use Closure;

class CommonMiddleware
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
        if(auth()->check())
		{	
	
		}
		else
		{
			return redirect('/login');
		}
		
		return $next($request);
    }
}
