<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Establecimiento;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class EstablecimientoController extends Controller
{
    public function misEstablecimientos(){
        $establecimiento = Auth::user()->establecimiento;

        if ($establecimiento) {
            return redirect('/misEstablecimientos/'.$establecimiento->id);
        }

        return view('misEstablecimientos');
    }
    public function create(Request $request){
        $user = Auth::user();
        $existing = $user->establecimiento;

        if ($existing) {
            return redirect('/misEstablecimientos/'.$existing->id)
                ->with('status', 'Tu cuenta ya tiene un establecimiento asignado.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'cif' => ['required', 'string', 'max:255'],
            'direccion' => ['required', 'string', 'max:255'],
            'provincia' => ['required', 'integer'],
            'municipio' => ['required', 'integer'],
            'telefono' => ['required', 'string', 'max:255'],
        ]);

        $establecimiento = $user->establecimiento()->firstOrCreate([], [
            'nombre' => $validated['name'],
            'cif' => $validated['cif'],
            'direccion' => $validated['direccion'],
            'provincia' => $validated['provincia'],
            'municipio' => $validated['municipio'],
            'telefono' => $validated['telefono'],
        ]);

        if (!$establecimiento->wasRecentlyCreated) {
            return redirect('/misEstablecimientos/'.$establecimiento->id)
                ->with('status', 'Tu cuenta ya tiene un establecimiento asignado.');
        }

        return redirect('/misEstablecimientos/'.$establecimiento->id);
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
