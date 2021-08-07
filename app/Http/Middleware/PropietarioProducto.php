<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Seccion;
use App\Models\Producto;
use App\Models\Carta;
use App\Models\Establecimiento;
use Illuminate\Support\Facades\Auth;
class PropietarioProducto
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
        $producto = Producto::find($request->productoId);
        $seccion = Seccion::find($producto->seccionId);
        $carta = Carta::find($seccion->cartaId);
        $establecimiento = Establecimiento::find($carta->establecimientoId);
        if($establecimiento->userId == Auth::user()->id){
            return $next($request);
        }
        else{
        abort(404);
        }
    }
}
