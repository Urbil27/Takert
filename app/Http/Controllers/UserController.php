<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Subscriptions\SubscriptionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Carta;
use App\Models\Seccion;
use App\Models\Producto;
use App\Models\User;
use App\Models\Establecimiento;

class UserController extends Controller
{
    public function showConfigurator()
    {
        if (Auth::guest()) {
            abort(404);
        } else {
            return view('profileConfigurator');

        }
    }

    public function gift(Request $request){
        $user = User::find($request->id);
        $user->trial_ends_at = $request->trialEnding;
        $user->save();
        return redirect("/admin/console");
    }
    public function edit(Request $request){
        $user = User::find($request->id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();
        return redirect("/admin/console");
        
    }

    public function ban(Request $request){
        $user = User::find($request->id);
        $user->banned = true;
        $user->save();
        return redirect("/admin/console");
    }
    public function unban(Request $request){
        $user = User::find($request->userId);
        $user->banned = false;
        $user->save();
        return redirect("/admin/console");
    }
    public function updateName(Request $request)
    {
        $user = Auth::user();
        $user->name = $request->name;
        $user->save();
        return redirect("/profile-configuration");
    }

    public function updateEmail(Request $request)
    {
        $user = Auth::user();
        $user->email = $request->email;
        $user->save();
        return redirect("/profile-configuration");

    }

    public function updatePassword(Request $request)
    {
        $oldPassword = $request->oldPassword;
        $newPassword = $request->newPassword;
        $userPasswordHash = Auth::user()->password;
        $newPasswordHash = Hash::make($newPassword);
        if (Hash::check($oldPassword, $userPasswordHash)) {
            $user = Auth::user();
            $user->password = $newPasswordHash;
            $user->save();
            return redirect("/profile-configuration");

        }else{
            return redirect("/profile-configuration");

        }
    }

    public function deleteMyAccount(Request $request)
    {
        $user = Auth::user();
        $password = $request->password;


        $passwordHash = Hash::make($password);
        $userPasswordHash = $user->password;

        if (Hash::check($password, $userPasswordHash)) {
            $this->deleteAccount($user);

            return redirect("/goodbye");
        }
    }


    public function deleteAccount($userId){
        $user = DB::table('users')->where('id', $userId);
        $establishments = DB::table('establecimientos')->where('userId',$userId)->get();

            foreach($establishments as $establishment){
                $this->deleteEstablishment($establishment->id);
            }

        $user->delete();
    }

    public function deleteEstablishment($establishmentId)
    {
        $establishment = Establecimiento::find($establishmentId);

        $cartas = DB::table('cartas')->where('establecimientoId', $establishmentId)->get();
        foreach ($cartas as $carta) {

            $this->borrarCarta($carta->id);
        }
        $establishment->delete();
    }

    public function borrarCarta($cartaId)
    {
        $carta = Carta::find($cartaId);
        $establecimientoId = $carta->establecimientoId;
        $seccionesCarta = DB::table('secciones')->where('cartaId', $cartaId)->get();
        foreach ($seccionesCarta as $seccion) {
            $productosSeccion = DB::table('productos')->where('seccionId', $seccion->id)->get();
            foreach ($productosSeccion as $producto) {
                $this->borrarProducto($producto->id);
            }
            $this->borrarSeccion($seccion->id);
        }
        $carta->delete();

        return redirect("/misEstablecimientos/" . $establecimientoId);


    }

    public function borrarSeccion($seccionId)
    {
        $seccion = Seccion::find($seccionId);
        $productosSeccion = DB::table('productos')->where('seccionId', $seccionId)->get();
        foreach ($productosSeccion as $producto) {
            $this->borrarProducto($producto->id);
        }
        $seccion->delete();
    }

    public function borrarProducto($productoId)
    {
        $producto = Producto::find($productoId);
        $fotoproducto = $producto->imagen;
        Storage::disk('public')->delete($fotoproducto);
        $producto->delete();
    }
}
