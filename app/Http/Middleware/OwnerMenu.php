<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Establishment;
use Illuminate\Support\Facades\Auth;
class OwnerMenu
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
        $menu = Menu::find($request->menu_id);
        $establishment = Establishment::find($menu->establishment_id);
        if($establishment->user_id == Auth::user()->id){
            return $next($request);
        }
        else{
        abort(404);
        }
    }
}
