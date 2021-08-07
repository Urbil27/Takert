<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Establecimiento;
use App\Models\Seccion;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;
class Propietario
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
            $establecimiento = Establecimiento::find($request->establecimientoId);
            if($establecimiento->userId == Auth::user()->id){
                return $next($request);
            }
            else{
            abort(404);
            }
           
            
        }
    }
}
