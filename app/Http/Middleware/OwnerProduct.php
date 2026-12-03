<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Section;
use App\Models\Product;
use App\Models\Menu;
use App\Models\Establishment;
use Illuminate\Support\Facades\Auth;
class OwnerProduct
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
        $product = Product::find($request->product_id);
        $section = Section::find($product->section_id);
        $menu = Menu::find($section->menu_id);
        $establishment = Establishment::find($menu->establishment_id);
        if($establishment->user_id == Auth::user()->id){
            return $next($request);
        }
        else{
        abort(404);
        }
    }
}
