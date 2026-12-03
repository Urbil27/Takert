<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;
use App\Models\Section;
use App\Models\Product;
use App\Models\Establishment;

class UserController extends Controller
{
    public function showConfigurator(){
        if(Auth::guest()){
            abort(404);
        }
        else{
            return view('profileConfiguration');

        }
    }
    public function updateName(Request $request){
        $user = Auth::user();
        $user->name = $request->name;
        $user->save();
        return redirect("/profile-configuration");
    }
    public function updateEmail(Request $request){
        $user = Auth::user();
        $user->email = $request->email;
        $user->save();
        return redirect("/profile-configuration");

    }
    public function updatePassword(Request $request){
        $oldPassword = $request->oldPassword;
        $newPassword = $request->newPassword;
        $userPasswordHash = Auth::user()->password;
        $newPasswordHash = Hash::make($newPassword);
        if(Hash::check($oldPassword, $userPasswordHash)){
            $user = Auth::user();
            $user->password = $newPasswordHash;
            $user->save();
            return redirect("/profile-configuration");
        }else{
            return redirect("/profile-configuration");
        }
    }

    public function deleteMyAccount(Request $request){
        $user = Auth::user();
        $password = $request->password;
        $passwordHash = Hash::make($password);
        $userPasswordHash = $user->password;

        if(Hash::check($password,$userPasswordHash)){
            $this->deleteAccount($user->id);
            return redirect("/goodbye");
        }
    }

    public function deleteAccount($userId){
        $user = DB::table('users')->where('id', $userId);
        $establishments = DB::table('establishments')->where('user_id',$userId)->get();

            foreach($establishments as $establishment){
                $this->deleteEstablishment($establishment->id);
            }


        $user->delete();
    }
    public function deleteEstablishment($establishmentId){
        $establishment = Establishment::find($establishmentId);
        $menus = DB::table('menus')->where('establishment_id',$establishmentId)->get();
        foreach($menus as $menu){
            $this->deleteMenu($menu->id);
        }
        $establishment->delete();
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
    public function deleteSectionRecord($sectionId){
        $section = Section::find($sectionId);
        $sectionProducts = DB::table('products')->where('section_id', $sectionId)->get();
        foreach($sectionProducts as $product){
            $this->deleteProductRecord($product->id);
        }
        $section->delete();
    }
    public function deleteProductRecord($productId){
        $product = Product::find($productId);
        $productPhoto = $product->image;
       Storage::disk('public')->delete($productPhoto);
        $product->delete();
    }
}
