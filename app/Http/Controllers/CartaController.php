<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carta;
use App\Models\Seccion;
use App\Models\Producto;
use App\Models\Archivo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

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
        //Aqui generamos un array asociativo donde metemos los productos dentro de las seccione correspondientes
        $seccionesToShow = Array();
        foreach($secciones as $seccion){
            $productosToPush = DB::table('productos')->where('seccionId', $seccion->id)->get();
            $seccionToPush = array("nombre"=>$seccion->nombre,"id"=>$seccion->id,"productos"=>$productosToPush);
            array_push($seccionesToShow, $seccionToPush);
        }
 
        return view('cartaAdmin')->with('carta', $carta)->with('secciones',$seccionesToShow);
    }
//Este metodo se usará para crear secciones
    public function crearSeccion(Request $request){
        $seccion = new Seccion;
        $seccion->nombre = $request->nombre;
        $seccion->cartaId = $request->id;
        $seccion->save();
        return redirect("/misEstablecimientos/".$request->establecimientoId."/".$request->id);
        
    }
    //A partir de aqui la gestion de los productos
    public function crearProducto(Request $request){
        $ultimoArchivo = Archivo::latest('id')->first();

        if($ultimoArchivo == null){
            $idUltimoArchivo = 0;
            $idArchivoNuevo = 1;
        }
        else{
            $idUltimoArchivo = $ultimoArchivo->id;
            $idArchivoNuevo = $idUltimoArchivo+1;
        }
       
       
        $producto = new Producto;
        if($request->hasFile("imagen")){
            $imagen = $request->file("imagen");
            $nombreimagen = Str::slug($request->titulo)."_".$idArchivoNuevo.".".$imagen->guessExtension();
            $ruta = public_path("img/productos/");
            //$imagen->move($ruta,$nombreimagen);
            copy($imagen->getRealPath(),$ruta.$nombreimagen);
            $producto->imagen = $nombreimagen;  
            $archivo = new Archivo;
            $archivo->nombre =  $nombreimagen;
            $archivo->save();         
            
        }
        $producto->titulo = $request->titulo;
        $producto->descripcion = $request->descripcion;
        $producto->precio = $request->precio;
        $producto->seccionId = $request->seccionId;
        $producto->save();
        return redirect("/misEstablecimientos/".$request->establecimientoId."/".$request->id);
    }
      
}
