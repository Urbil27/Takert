<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function showConfigurator(){
        if(Auth::guest()){
            abort(404);
        }
        else{
            return view('profileConfigurator');

        }
    }
    public function updateName(Request $request){
        $user = Auth::user();
        $user->name = $request->name;
        $user->save();
    }
    public function updateEmail(Request $request){
        $user = Auth::user();
        $user->email = $request->email;
        $user->save();
    }
    public function updatePassword(Request $request){
        $oldPassword = $request->oldPassword;
        $newPassword = $request->newPassword;
        $userPasswordHash = Auth::user()->password;
        $oldPasswordHash = Hash::make($oldPassword);
        $newPasswordHash = Hash::make($newPassword);
        if(Hash::check($oldPassword, $userPasswordHash)){
            $user = Auth::user();
            $user->password = $newPasswordHash;
            $user->save();
        }
        else{
            dd($oldPasswordHash);
        }
    }

    public function deleteMyAccount(Request $request){
        $user = Auth::user();
        $password = $request->password;
        
        $passwordHash = Hash::make($password);
        $userPasswordHash = $user->password;
        dd(Hash::check($userPasswordHash,$passwordHash));
        if(Hash::check($userPasswordHash,$passwordHash)){
            dd("entro");
            deleteAccount($user->id);
            return redirect("/goodbye");
        }
    }

    public function deleteAccount($userId){
        $user = DB::table('users')->where('id', $userId);
        $establishments = DB::table('establecimientos')->where('userId',$userId);
        foreach($establishments as $establishment){
            EstablecimientosController::deleteEstablishment($establishment->id);
        }
        $user->delete();
    }
}
