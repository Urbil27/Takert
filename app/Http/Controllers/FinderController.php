<?php

namespace App\Http\Controllers;
use App\Models\Establecimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinderController extends Controller
{
    public function buscarRestaurante(Request $request){
        $establecimientos = DB::table('establecimientos')->where('provincia', $request->provincia)->where('municipio', $request->municipio)->get();
        return view('finderResponse')->with('establecimientos', $establecimientos);
    }
}
