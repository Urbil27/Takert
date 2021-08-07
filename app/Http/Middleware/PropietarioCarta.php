<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Carta;
use App\Models\Establecimiento;
use Illuminate\Support\Facades\Auth;
class PropietarioCarta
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
        $carta = Carta::find($request->cartaId);
        $establecimiento = Establecimiento::find($carta->establecimientoId);
        if($establecimiento->userId == Auth::user()->id){
            return $next($request);
        }
        else{
        abort(404);
        }
    }
}
