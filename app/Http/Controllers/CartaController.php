<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carta;
use App\Models\Seccion;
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
    //Este metodo mostrará el usuario todo el contenido de la carta
    public function show(Request $request){
        $carta=Carta::find($request->cartaId);
        $secciones = DB::table('secciones')->where('cartaId',$carta->id)->get();
        //Aqui generamos un array asociativop donde metemos los productos dentro de las seccione correspondientes
        $seccionesToShow = Array();
        foreach($secciones as $seccion){
            $productosToPush = DB::table('productos')->where('seccionId', $seccion->id)->get();
            $seccionToPush = array("nombre"=>$seccion->nombre,"id"=>$seccion->id,"productos"=>$productosToPush);
            array_push($seccionesToShow, $seccionToPush);
        }
 
        return view('cartaAdmin')->with('carta', $carta)->with('secciones',$seccionesToShow);
    }

    public function crearSeccion(Request $request){
        $seccion = new Seccion;
        $seccion->nombre = $request->nombre;
        $seccion->cartaId = $request->id;
        $seccion->save();
        
    }
}
