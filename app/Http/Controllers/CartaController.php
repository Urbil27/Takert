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
         if($request->menu=="on"){
            $carta->menu=true;
         }
         if($request->PDF=="on"){
            $carta->PDF=true;
            $ruta = Storage::disk('public')->putFile('pdf', $request->PDFFile);
            $carta->URLPDF = $ruta;

         }
         if($request->precio!= null){
            $carta->precioMenu = $request->precio;
         }
         $carta->save();
         return redirect('/misEstablecimientos/'.$request->establecimientoId);
    }
    public function enableMenu($menuId){
        $carta = Carta::find($menuId);
        $carta->activado = true;
        $carta->save();
        return redirect("/misEstablecimientos/".$carta->establecimientoId."/".$carta->id);
    }
    public function disableMenu($menuId){
        $carta = Carta::find($menuId);
        $carta->activado = false;
        $carta->save();
        return redirect("/misEstablecimientos/".$carta->establecimientoId."/".$carta->id);
    }
    public function misCartas($establecimientoId)
    {
        $establecimiento = Establecimiento::find($establecimientoId);
        $cartas = DB::table('cartas')->where('establecimientoId', $establecimientoId)->get();
        return view('misCartas')->with('cartas', $cartas)->with('establecimiento', $establecimiento);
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
        if($carta->PDF == true){
            return view('cartaPDF')->with('carta', $carta);
        }
        if($carta->menu == true){
            return view('templates.menu.default.menuPublic')->with('carta', $carta)->with('secciones', $seccionesToShow);
        }
        return view('templates.carta.default.cartaPublic')->with('carta', $carta)->with('secciones',$seccionesToShow);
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
        if($carta->PDF == true){
            return view('cartaPDFAdmin')->with('carta', $carta);
        }
        if($carta->menu == true){
            return view('templates.menu.default.menuAdmin')->with('carta', $carta)->with('secciones', $seccionesToShow);
        }
        return view('templates.carta.default.cartaAdmin')->with('carta', $carta)->with('secciones',$seccionesToShow);
    }
//Este metodo se usará para crear secciones
    public function crearSeccion(Request $request){
        $seccion = new Seccion;
        $seccion->nombre = $request->nombre;
        $seccion->cartaId = $request->cartaId;
        $seccion->save();
        return redirect("/misEstablecimientos/".$request->establecimientoId."/".$request->cartaId);
    }
    //Gestión de notas
    public function createTopNote(Request $request){
            $carta = Carta::find($request->cartaId);
            $carta->topNotes = $request->note;
            $carta->save();
            return redirect("/misEstablecimientos/".$carta->establecimientoId."/".$carta->id);

    }
    public function createBottomNote(Request $request){
        $carta = Carta::find($request->cartaId);
        $carta->bottomNotes = $request->note;
        $carta->save();
        return redirect("/misEstablecimientos/".$carta->establecimientoId."/".$carta->id);
    }
    //Eliminacion de notas
    public function deleteTopNotes($cartaId){
        $carta = Carta::find($cartaId);
        $carta->topNotes = null;
        $carta->save();
        return redirect("/misEstablecimientos/".$carta->establecimientoId."/".$carta->id);

    }
    public function deleteBottomNotes($cartaId){
        $carta = Carta::find($cartaId);
        $carta->bottomNotes = null;
        $carta->save();
        return redirect("/misEstablecimientos/".$carta->establecimientoId."/".$carta->id);

    }
    //A partir de aqui la gestion de los productos
    public function crearProducto(Request $request){
        $request->validate([
            'imagen' => ['nullable', 'image', 'max:10240'],
        ]);

        $producto = new Producto;
        if($request->hasFile('imagen')){
            $ruta = Storage::disk('public')->putFile('productos', $request->imagen);
            $producto->imagen = $ruta;
        }
        $producto->titulo = $request->titulo;
        $producto->descripcion = $request->descripcion;
        $producto->precio = $request->precio;
        $producto->seccionId = $request->seccionId;
        if($request->altramuz=="on"){
            $producto->altramuz=true;
        }
        if($request->altramuz=="on"){
            $producto->altramuz=true;
        }
        if($request->apio=="on"){
            $producto->apio=true;
        }
        if($request->cacahuetes=="on"){
            $producto->cacahuetes=true;
        }
        if($request->cereales=="on"){
            $producto->cereales=true;
        }
        if($request->crustaceo=="on"){
            $producto->crustaceo=true;
        }
        if($request->frutosSecos=="on"){
            $producto->frutosSecos=true;
        }
        if($request->huevos=="on"){
            $producto->huevos=true;
        }
        if($request->lacteos=="on"){
            $producto->lacteos=true;
        }
        if($request->moluscos=="on"){
            $producto->moluscos=true;
        }
        if($request->mostaza=="on"){
            $producto->mostaza=true;
        }
        if($request->sesamo=="on"){
            $producto->sesamo=true;
        }
        if($request->soja=="on"){
            $producto->soja=true;
        }
        if($request->sulfitos=="on"){
            $producto->sulfitos=true;
        }
        if($request->pescado=="on"){
            $producto->pescado=true;
        }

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
    function editarCarta(Request $request){
        $carta = Carta::find($request->cartaId);
        $cartaId = $carta->id;
        $establecimientoId = $carta->establecimientoId;
        $carta->nombre = $request->nombre;
        $carta->save();
        return redirect("/misEstablecimientos/".$establecimientoId."/".$cartaId);
    }
    public function editarSeccion(Request $request){
        $seccion = Seccion::find($request->seccionId);
        $carta = Carta::find($seccion->cartaId);
        $cartaId = $carta->id;
        $establecimientoId = $carta->establecimientoId;
        $seccion->nombre = $request->nombre;
        $seccion->save();
        return redirect("/misEstablecimientos/".$establecimientoId."/".$cartaId);
    }
    public function editarProducto(Request $request){
        $request->validate([
            'imagen' => ['nullable', 'image', 'max:10240'],
        ]);

        $producto = Producto::find($request->productoId);
        $seccion = Seccion::find($producto->seccionId);
        $carta = Carta::find($seccion->cartaId);
        $cartaId = $carta->id;
        $establecimientoId = $carta->establecimientoId;

        if(!$request->hasFile('imagen')){
            $producto->imagen = $producto->imagen;
        }
        else{
            Storage::disk('public')->delete($producto->imagen);
            $ruta = Storage::disk('public')->putFile('productos', $request->imagen);
            $producto->imagen = $ruta;

        }
        $producto->titulo = $request->nombre;
        $producto->descripcion = $request->descripcion;
        $producto->precio = $request->precio;
        $producto->seccionId = $producto->seccionId;
        if($request->altramuz=="on"){
            $producto->altramuz=true;
        }
        else{
            $producto->altramuz=false;
        }
        if($request->apio=="on"){
            $producto->apio=true;
        }
        else{
            $producto->apio=false;
        }
        if($request->cacahuetes=="on"){
            $producto->cacahuetes=true;
        }
        else{
            $producto->cacahuetes=false;
        }
        if($request->cereales=="on"){
            $producto->cereales=true;
        }
        else{
            $producto->cereales=false;
        }
        if($request->crustaceo=="on"){
            $producto->crustaceo=true;
        }
        else{
            $producto->crustaceo=false;
        }
        if($request->frutosSecos=="on"){
            $producto->frutosSecos=true;
        }
        else{
            $producto->frutosSecos=false;
        }
        if($request->huevos=="on"){
            $producto->huevos=true;
        }
        else{
            $producto->huevos=false;
        }
        if($request->lacteos=="on"){
            $producto->lacteos=true;
        }
        else{
            $producto->lacteos=false;
        }
        if($request->moluscos=="on"){
            $producto->moluscos=true;
        }
        else{
            $producto->moluscos=false;
        }
        if($request->mostaza=="on"){
            $producto->mostaza=true;
        }
        else{
            $producto->mostaza=false;
        }
        if($request->sesamo=="on"){
            $producto->sesamo=true;
        }
        else{
            $producto->sesamo=false;
        }
        if($request->soja=="on"){
            $producto->soja=true;
        }
        else{
            $producto->soja=false;
        }
        if($request->sulfitos=="on"){
            $producto->sulfitos=true;
        }
        else{
            $producto->sulfitos=false;
        }
        if($request->pescado=="on"){
            $producto->pescado=true;
        }
        else{
            $producto->pescado=false;
        }
        $producto->save();
        return redirect("/misEstablecimientos/".$establecimientoId."/".$cartaId);
    }
    public function showCartasPublic($establecimientoId){
        $cartas = DB::table('cartas')->where('establecimientoId', $establecimientoId)->get();
        $establecimiento = Establecimiento::find($establecimientoId);
        return view('cartasPublic')->with('cartas', $cartas)->with('establecimiento', $establecimiento);
    }
    public function ocultar(Request $request){
        $productoId = $request->productoId;
        $producto = Producto::find($productoId);
        $seccion = Seccion::find($producto->seccionId);
        $carta = Carta::find($seccion->cartaId);
        $establecimiento = Establecimiento::find($carta->establecimientoId);

        $producto->activado = false;
        $producto->save();
        return redirect('/misEstablecimientos/'.$establecimiento->id.'/'.$carta->id);
    }
    public function publicarProducto(Request $request){
        $productoId = $request->productoId;
        $producto = Producto::find($productoId);
        $seccion = Seccion::find($producto->seccionId);
        $carta = Carta::find($seccion->cartaId);
        $establecimiento = Establecimiento::find($carta->establecimientoId);

        $producto->activado = true;
        $producto->save();
        return redirect('/misEstablecimientos/'.$establecimiento->id.'/'.$carta->id);
    }
    public function marcarAgotado(Request $request){
        $productoId = $request->productoId;
        $producto = Producto::find($productoId);
        $seccion = Seccion::find($producto->seccionId);
        $carta = Carta::find($seccion->cartaId);
        $establecimiento = Establecimiento::find($carta->establecimientoId);
        $producto = Producto::find($productoId);
        $producto->agotado = true;
        $producto->save();
        return redirect('/misEstablecimientos/'.$establecimiento->id.'/'.$carta->id);
    }
    public function marcarEnStock(Request $request){
        $productoId = $request->productoId;
        $producto = Producto::find($productoId);
        $seccion = Seccion::find($producto->seccionId);
        $carta = Carta::find($seccion->cartaId);
        $establecimiento = Establecimiento::find($carta->establecimientoId);
        $producto = Producto::find($productoId);
        $producto->agotado = false;
        $producto->save();
        return redirect('/misEstablecimientos/'.$establecimiento->id.'/'.$carta->id);

    }
}
