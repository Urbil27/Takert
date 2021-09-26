<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BetaActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if(Auth::user->beta_active){
            return $next($request);
        }
        else{
            return view('BetaNotActive');
        }
    }
}
