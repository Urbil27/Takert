<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carta;
use Illuminate\Support\Facades\Auth;
use App\Models\Establecimiento;
use Illuminate\Support\Facades\DB;

class CartaController extends Controller
{
    //
    public function create(Request $request){
         $carta = new Carta;
         $carta->nombre = $request->nombre;
         $carta->icono = $request->icono;
         $carta->establecimientoId = $request->establecimientoId;
         $carta->save();
         return redirect('/misEstablecimientos/'.$request->establecimientoId);
    }
    public function misCartas($establecimientoId)
    {
        $establecimiento = Establecimiento::find($establecimientoId);
        $userID = Auth::user()->id;
        $establecimientoUserID = Establecimiento::find($establecimientoId)->userId;
        if($userID == $establecimientoUserID){
            $cartas = DB::table('cartas')->where('establecimientoId', $establecimientoId)->get();
            return view('misCartas')->with('cartas', $cartas)->with('establecimiento', $establecimiento);
        }
        else{
            abort(404);
        }
   
        
    }
}
