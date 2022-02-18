<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Carta;
class MenuActivated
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
       // dd($request);
        $menu = Carta::find($request->cartaId);
        if($menu->activado){
            return $next($request);

        }
        else{
            abort(404);
        }
    }
}
