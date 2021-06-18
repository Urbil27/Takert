<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carta;
use Illuminate\Support\Facades\Auth;
class CartaController extends Controller
{
    //
    public function create(Request $request){
         $carta = new Carta;
         $userID = Auth::user()->id;
         $carta->nombre = $request->nombre;
         $carta->icono = $request->icono;
         $carta->userId = $userID;
         $carta->save();
    }
    public function misCartas()
    {
        return view('misCartas');
    }
}
