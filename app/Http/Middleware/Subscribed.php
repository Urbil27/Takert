<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Subscribed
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
        $user = Auth::user();
        $date = date("Y-m-d");
        if ($user->subscribed('default')) {
            return $next($request);
        }
        else if($user->trial_ends_at>$date){
            return $next($request);
        }
        return redirect(route('plans'));
    }
}
