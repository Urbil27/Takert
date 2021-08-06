<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carta;
use App\Models\Seccion;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Establecimiento;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File; 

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
    public function showPublic(Request $request){
        $carta=Carta::find($request->cartaId);
        $secciones = DB::table('secciones')->where('cartaId',$carta->id)->get();
        //Aqui generamos un array asociativo donde metemos los productos dentro de las seccione correspondientes
        $seccionesToShow = Array();
        foreach($secciones as $seccion){
            $productosToPush = DB::table('productos')->where('seccionId', $seccion->id)->get();
            $seccionToPush = array("nombre"=>$seccion->nombre,"id"=>$seccion->id,"productos"=>$productosToPush);
            array_push($seccionesToShow, $seccionToPush);
        }
        return view('cartaPublic')->with('carta', $carta)->with('secciones',$seccionesToShow);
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
        $producto = new Producto;
        $ruta = Storage::disk('public')->putFile('productos', $request->imagen);
        $producto->imagen = $ruta;
        $producto->titulo = $request->titulo;
        $producto->descripcion = $request->descripcion;
        $producto->precio = $request->precio;
        $producto->seccionId = $request->seccionId;
        $producto->save();
        return redirect("/misEstablecimientos/".$request->establecimientoId."/".$request->id);
    }
   
    public function borrarProducto($productoId){
        $producto = Producto::find($productoId);
        $fotoproducto = $producto->imagen;
       Storage::disk('public')->delete($fotoproducto);
        $producto->delete();
    }
    public function borrarProductoPub($productoId){
        $producto = Producto::find($productoId);
        $seccion = Seccion::find($producto->seccionId);
        $carta = Carta::find($seccion->cartaId);
        $cartaId = $carta->id;
        $establecimientoId = $carta->establecimientoId;
        $this->borrarProducto($productoId);
        return redirect("/misEstablecimientos/".$establecimientoId."/".$cartaId);
    }
    public function borrarSeccion($seccionId){
        $seccion = Seccion::find($seccionId);
        $productosSeccion = DB::table('productos')->where('seccionId', $seccionId)->get();
        foreach($productosSeccion as $producto){
            $this->borrarProducto($producto->id);
        }
        $seccion->delete();
    }
    public function borrarSeccionPub($seccionId){
        $seccion = Seccion::find($seccionId);
        $carta = Carta::find($seccion->cartaId);
        $cartaId = $carta->id;
        $establecimientoId = $carta->establecimientoId;
        $this->borrarSeccion($seccionId);
        return redirect("/misEstablecimientos/".$establecimientoId."/".$cartaId);
    }
    public function borrarCarta($cartaId){
        $carta = Carta::find($cartaId);
        $establecimientoId = $carta->establecimientoId;
        $seccionesCarta = DB::table('secciones')->where('cartaId', $cartaId)->get();
        foreach($seccionesCarta as $seccion){
            $productosSeccion = DB::table('productos')->where('seccionId', $seccion->id)->get();
            foreach($productosSeccion as $producto){
                $this->borrarProducto($producto->id);
            }
            $this->borrarSeccion($seccion->id);
        }
        $carta->delete();
        return redirect("/misEstablecimientos/".$establecimientoId);
    }
    public function editarCarta(Request $request){
        $carta = Carta::find($request->id);
        $cartaId = $carta->id;
        $establecimientoId = $carta->establecimientoId;
        $carta->nombre = $request->nombre;
        $carta->save();
        return redirect("/misEstablecimientos/".$establecimientoId."/".$cartaId);
    }
    public function editarSeccion(Request $request){
        $seccion = Seccion::find($request->id);
        $carta = Carta::find($seccion->cartaId);
        $cartaId = $carta->id;
        $establecimientoId = $carta->establecimientoId;
        $seccion->nombre = $request->nombre;
        $seccion->save();
        return redirect("/misEstablecimientos/".$establecimientoId."/".$cartaId);
    }
    public function editarProducto(Request $request){
        $producto = Producto::find($request->id);
        $seccion = Seccion::find($producto->seccionId);
        $carta = Carta::find($seccion->cartaId);
        $cartaId = $carta->id;
        $establecimientoId = $carta->establecimientoId;
       
        if($request->imagen == null){
            $producto->imagen = $producto->imagen;
        }
        else{
            Storage::disk('public')->delete('productos', $producto->imagen);
            $ruta = Storage::disk('public')->putFile('productos', $request->imagen);
            $producto->imagen = $ruta;

        }
        $producto->titulo = $request->nombre;
        $producto->descripcion = $request->descripcion;
        $producto->precio = $request->precio;
        $producto->seccionId = $producto->seccionId;
        $producto->save();
        return redirect("/misEstablecimientos/".$establecimientoId."/".$cartaId);
    }   
    public function showCartasPublic($establecimientoId){
        $cartas = DB::table('cartas')->where('establecimientoId', $establecimientoId)->get();
        $establecimiento = Establecimiento::find($establecimientoId);
        return view('cartasPublic')->with('cartas', $cartas)->with('establecimiento', $establecimiento);
    }
}
