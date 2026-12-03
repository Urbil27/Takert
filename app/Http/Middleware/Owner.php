<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Establishment;
use App\Models\Section;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
class Owner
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
        if(Auth::guest()){
            abort(404);
        }
        else{
            $establishment = Establishment::find($request->establishment_id);

            if($establishment == null || $establishment->user_id != Auth::user()->id) {
                return abort(404);
            }
            return $next($request);
        }
    }
}
