<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class Admin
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
			if(auth()->user()->user_type != "admin")
			{
				return abort(401);
			}			
		}
		else
		{
			return redirect('/login');
		}
		
		return $next($request);
		
    }
}