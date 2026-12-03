<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Section;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Establishment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class MenuController extends Controller
{
    //
    public function create(Request $request){
         $menu = new Menu;
         $menu->name = $request->name;
         $menu->icon = $request->icon;
         $menu->establishment_id = $request->establishment_id;
         if($request->is_menu=="on"){
            $menu->is_menu=true;
         }
         if($request->is_pdf=="on"){
            $menu->is_pdf=true;
            $path = Storage::disk('public')->putFile('pdf', $request->pdf_file);
            $menu->pdf_url = $path;

         }
         if($request->menu_price != null){
            $menu->menu_price = $request->menu_price;
         }
         $menu->save();
         return redirect('/my-establishments/'.$request->establishment_id);
    }
    public function enableMenu($menuId){
        $menu = Menu::find($menuId);
        $menu->is_active = true;
        $menu->save();
        return redirect("/my-establishments/".$menu->establishment_id."/".$menu->id);
    }
    public function disableMenu($menuId){
        $menu = Menu::find($menuId);
        $menu->is_active = false;
        $menu->save();
        return redirect("/my-establishments/".$menu->establishment_id."/".$menu->id);
    }
    public function myMenus($establishmentId)
    {
        $establishment = Establishment::find($establishmentId);
        $menus = DB::table('menus')->where('establishment_id', $establishmentId)->get();
        return view('myMenus')->with('menus', $menus)->with('establishment', $establishment);
    }

    public function showPublic(Request $request){
        $menu=Menu::find($request->menu_id);
        $sections = DB::table('sections')->where('menu_id',$menu->id)->get();
        //Aqui generamos un array asociativo donde metemos los productos dentro de las seccione correspondientes
        $sectionsToShow = Array();
        foreach($sections as $section){
            $productsToPush = DB::table('products')->where('section_id', $section->id)->get();
            $sectionToPush = array("name"=>$section->name,"id"=>$section->id,"products"=>$productsToPush);
            array_push($sectionsToShow, $sectionToPush);
        }
        if($menu->is_pdf == true){
            return view('menuPDF')->with('menu', $menu);
        }
        if($menu->is_menu == true){
            return view('templates.menu.default.publicMenu')->with('menu', $menu)->with('sections', $sectionsToShow);
        }
        return view('templates.card.default.publicMenu')->with('menu', $menu)->with('sections',$sectionsToShow);
    }
    //Este metodo mostrará el usuario todo el contenido de la carta
    public function show(Request $request){
        $menu=Menu::find($request->menu_id);
        $sections = DB::table('sections')->where('menu_id',$menu->id)->get();
        //Aqui generamos un array asociativo donde metemos los productos dentro de las seccione correspondientes
        $sectionsToShow = Array();
        foreach($sections as $section){
            $productsToPush = DB::table('products')->where('section_id', $section->id)->get();
            $sectionToPush = array("name"=>$section->name,"id"=>$section->id,"products"=>$productsToPush);
            array_push($sectionsToShow, $sectionToPush);
        }
        if($menu->is_pdf == true){
            return view('menuPDFAdmin')->with('menu', $menu);
        }
        if($menu->is_menu == true){
            return view('templates.menu.default.adminMenu')->with('menu', $menu)->with('sections', $sectionsToShow);
        }
        return view('templates.card.default.adminMenu')->with('menu', $menu)->with('sections',$sectionsToShow);
    }
//Este metodo se usará para crear secciones
    public function createSection(Request $request){
        $section = new Section;
        $section->name = $request->name;
        $section->menu_id = $request->menu_id;
        $section->save();
        return redirect("/my-establishments/".$request->establishment_id."/".$request->menu_id);
    }
    //Gestión de notas
    public function createTopNote(Request $request){
            $menu = Menu::find($request->menu_id);
            $menu->top_notes = $request->note;
            $menu->save();
            return redirect("/my-establishments/".$menu->establishment_id."/".$menu->id);

    }
    public function createBottomNote(Request $request){
        $menu = Menu::find($request->menu_id);
        $menu->bottom_notes = $request->note;
        $menu->save();
        return redirect("/my-establishments/".$menu->establishment_id."/".$menu->id);
    }
    //Eliminacion de notas
    public function deleteTopNotes($menuId){
        $menu = Menu::find($menuId);
        $menu->top_notes = null;
        $menu->save();
        return redirect("/my-establishments/".$menu->establishment_id."/".$menu->id);

    }
    public function deleteBottomNotes($menuId){
        $menu = Menu::find($menuId);
        $menu->bottom_notes = null;
        $menu->save();
        return redirect("/my-establishments/".$menu->establishment_id."/".$menu->id);

    }
    //A partir de aqui la gestion de los productos
    public function createProduct(Request $request){
        $request->validate([
            'image' => ['nullable', 'image', 'max:10240'],
        ]);

        $product = new Product;
        if($request->hasFile('image')){
            $path = Storage::disk('public')->putFile('products', $request->image);
            $product->image = $path;
        }
        $product->title = $request->title;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->section_id = $request->section_id;
        if($request->lupin=="on"){
            $product->lupin=true;
        }
        if($request->lupin=="on"){
            $product->lupin=true;
        }
        if($request->celery=="on"){
            $product->celery=true;
        }
        if($request->peanuts=="on"){
            $product->peanuts=true;
        }
        if($request->cereals=="on"){
            $product->cereals=true;
        }
        if($request->crustaceans=="on"){
            $product->crustaceans=true;
        }
        if($request->tree_nuts=="on"){
            $product->tree_nuts=true;
        }
        if($request->eggs=="on"){
            $product->eggs=true;
        }
        if($request->dairy=="on"){
            $product->dairy=true;
        }
        if($request->molluscs=="on"){
            $product->molluscs=true;
        }
        if($request->mustard=="on"){
            $product->mustard=true;
        }
        if($request->sesame=="on"){
            $product->sesame=true;
        }
        if($request->soy=="on"){
            $product->soy=true;
        }
        if($request->sulphites=="on"){
            $product->sulphites=true;
        }
        if($request->fish=="on"){
            $product->fish=true;
        }

        $product->save();
        return redirect("/my-establishments/".$request->establishment_id."/".$request->menu_id);
    }

    public function deleteProductRecord($productId){
        $product = Product::find($productId);
        $productPhoto = $product->image;
       Storage::disk('public')->delete($productPhoto);
        $product->delete();
    }
    public function deleteProduct($productId){
        $product = Product::find($productId);
        $section = Section::find($product->section_id);
        $menu = Menu::find($section->menu_id);
        $menuId = $menu->id;
        $establishmentId = $menu->establishment_id;
        $this->deleteProductRecord($productId);
        return redirect("/my-establishments/".$establishmentId."/".$menuId);
    }
    public function deleteSectionRecord($sectionId){
        $section = Section::find($sectionId);
        $sectionProducts = DB::table('products')->where('section_id', $sectionId)->get();
        foreach($sectionProducts as $product){
            $this->deleteProductRecord($product->id);
        }
        $section->delete();
    }
    public function deleteSection($sectionId){
        $section = Section::find($sectionId);
        $menu = Menu::find($section->menu_id);
        $menuId = $menu->id;
        $establishmentId = $menu->establishment_id;
        $this->deleteSectionRecord($sectionId);
        return redirect("/my-establishments/".$establishmentId."/".$menuId);
    }

    public function deleteMenu($menuId){
        $menu = Menu::find($menuId);
        $establishmentId = $menu->establishment_id;
        $menuSections = DB::table('sections')->where('menu_id', $menuId)->get();
        foreach($menuSections as $section){
            $sectionProducts = DB::table('products')->where('section_id', $section->id)->get();
            foreach($sectionProducts as $product){
                $this->deleteProductRecord($product->id);
            }
            $this->deleteSectionRecord($section->id);
        }
        $menu->delete();
        return redirect("/my-establishments/".$establishmentId);

    }
    function editMenu(Request $request){
        $menu = Menu::find($request->menu_id);
        $menuId = $menu->id;
        $establishmentId = $menu->establishment_id;
        $menu->name = $request->name;
        $menu->save();
        return redirect("/my-establishments/".$establishmentId."/".$menuId);
    }
    public function editSection(Request $request){
        $section = Section::find($request->section_id);
        $menu = Menu::find($section->menu_id);
        $menuId = $menu->id;
        $establishmentId = $menu->establishment_id;
        $section->name = $request->name;
        $section->save();
        return redirect("/my-establishments/".$establishmentId."/".$menuId);
    }
    public function editProduct(Request $request){
        $request->validate([
            'image' => ['nullable', 'image', 'max:10240'],
        ]);

        $product = Product::find($request->product_id);
        $section = Section::find($product->section_id);
        $menu = Menu::find($section->menu_id);
        $menuId = $menu->id;
        $establishmentId = $menu->establishment_id;

        if(!$request->hasFile('image')){
            $product->image = $product->image;
        }
        else{
            Storage::disk('public')->delete($product->image);
            $path = Storage::disk('public')->putFile('products', $request->image);
            $product->image = $path;

        }
        $product->title = $request->title;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->section_id = $product->section_id;
        if($request->lupin=="on"){
            $product->lupin=true;
        }
        else{
            $product->lupin=false;
        }
        if($request->celery=="on"){
            $product->celery=true;
        }
        else{
            $product->celery=false;
        }
        if($request->peanuts=="on"){
            $product->peanuts=true;
        }
        else{
            $product->peanuts=false;
        }
        if($request->cereals=="on"){
            $product->cereals=true;
        }
        else{
            $product->cereals=false;
        }
        if($request->crustaceans=="on"){
            $product->crustaceans=true;
        }
        else{
            $product->crustaceans=false;
        }
        if($request->tree_nuts=="on"){
            $product->tree_nuts=true;
        }
        else{
            $product->tree_nuts=false;
        }
        if($request->eggs=="on"){
            $product->eggs=true;
        }
        else{
            $product->eggs=false;
        }
        if($request->dairy=="on"){
            $product->dairy=true;
        }
        else{
            $product->dairy=false;
        }
        if($request->molluscs=="on"){
            $product->molluscs=true;
        }
        else{
            $product->molluscs=false;
        }
        if($request->mustard=="on"){
            $product->mustard=true;
        }
        else{
            $product->mustard=false;
        }
        if($request->sesame=="on"){
            $product->sesame=true;
        }
        else{
            $product->sesame=false;
        }
        if($request->soy=="on"){
            $product->soy=true;
        }
        else{
            $product->soy=false;
        }
        if($request->sulphites=="on"){
            $product->sulphites=true;
        }
        else{
            $product->sulphites=false;
        }
        if($request->fish=="on"){
            $product->fish=true;
        }
        else{
            $product->fish=false;
        }
        $product->save();
        return redirect("/my-establishments/".$establishmentId."/".$menuId);
    }
    public function showPublicMenus($establishmentId){
        $menus = DB::table('menus')->where('establishment_id', $establishmentId)->get();
        $establishment = Establishment::find($establishmentId);
        return view('publicMenus')->with('menus', $menus)->with('establishment', $establishment);
    }
    public function hide(Request $request){
        $productId = $request->product_id;
        $product = Product::find($productId);
        $section = Section::find($product->section_id);
        $menu = Menu::find($section->menu_id);
        $establishment = Establishment::find($menu->establishment_id);

        $product->is_active = false;
        $product->save();
        return redirect('/my-establishments/'.$establishment->id.'/'.$menu->id);
    }
    public function publishProduct(Request $request){
        $productId = $request->product_id;
        $product = Product::find($productId);
        $section = Section::find($product->section_id);
        $menu = Menu::find($section->menu_id);
        $establishment = Establishment::find($menu->establishment_id);

        $product->is_active = true;
        $product->save();
        return redirect('/my-establishments/'.$establishment->id.'/'.$menu->id);
    }
    public function markSoldOut(Request $request){
        $productId = $request->product_id;
        $product = Product::find($productId);
        $section = Section::find($product->section_id);
        $menu = Menu::find($section->menu_id);
        $establishment = Establishment::find($menu->establishment_id);
        $product = Product::find($productId);
        $product->is_sold_out = true;
        $product->save();
        return redirect('/my-establishments/'.$establishment->id.'/'.$menu->id);
    }
    public function markInStock(Request $request){
        $productId = $request->product_id;
        $product = Product::find($productId);
        $section = Section::find($product->section_id);
        $menu = Menu::find($section->menu_id);
        $establishment = Establishment::find($menu->establishment_id);
        $product = Product::find($productId);
        $product->is_sold_out = false;
        $product->save();
        return redirect('/my-establishments/'.$establishment->id.'/'.$menu->id);

    }
}
