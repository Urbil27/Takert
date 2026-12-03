<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Menu;
class MenuActive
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
        $menu = Menu::find($request->menu_id);
        if($menu->is_active){
            return $next($request);

        }
        else{
            abort(404);
        }
    }
}
