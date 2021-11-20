<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Establecimiento;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class EstablecimientoController extends Controller
{
    public function misEstablecimientos(){
        $establecimientos = DB::table('establecimientos')->where('userId', Auth::user()->id)->get();
        return view('misEstablecimientos')->with('establecimientos', $establecimientos);
    }
    public function create(Request $request){

        $establecimiento = new Establecimiento();
        $establecimiento->nombre = $request->name;
        $establecimiento->cif = $request->cif;
        $establecimiento->direccion = $request->direccion;
        $establecimiento->provincia = $request->provincia;
        $establecimiento->municipio = $request->municipio;
        $establecimiento->telefono = $request->telefono;
        $establecimiento->userId = Auth::user()->id;
        $establecimiento->save();
        return redirect('/misEstablecimientos');
    }
    public function showMap(Request $request){
        $establecimiento = Establecimiento::find($request->establecimientoId);
        return view('addMap')->with('establecimiento', $establecimiento);
    }
    public function addMap(Request $request){
     
        $establecimiento = Establecimiento::find($request->id);
        
        $establecimiento->latitud = $request->lat;
        $establecimiento->longitud = $request->long;
        $establecimiento->save();
        return redirect('/misEstablecimientos/'.$establecimiento->id);
    }
    
    public function deleteEstablishment($establishmentId){
        $establishment = Establecimiento::find($establishmentId);
        $cartas = DB::table('cartas')->where('establecimientoId',$establishmentId);
        foreach($cartas as $carta){
            $this->borrarCarta($carta->id);    
        }
        $establishment->delete();
    }
    
    
}
