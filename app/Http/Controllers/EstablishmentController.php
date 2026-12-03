<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Establishment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class EstablishmentController extends Controller
{
    public function myEstablishments(){
        $establishment = Auth::user()->establishment;

        if ($establishment) {
            return redirect('/my-establishments/'.$establishment->id);
        }

        return view('myEstablishments');
    }
    public function create(Request $request){
        $user = Auth::user();
        $existing = $user->establishment;

        if ($existing) {
            return redirect('/my-establishments/'.$existing->id)
                ->with('status', __('Your account already has an establishment assigned.'));
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'province_id' => ['required', 'integer'],
            'municipality_id' => ['required', 'integer'],
            'phone' => ['required', 'string', 'max:255'],
        ]);

        $establishment = $user->establishment()->firstOrCreate([], [
            'name' => $validated['name'],
            'address' => $validated['address'],
            'province_id' => $validated['province_id'],
            'municipality_id' => $validated['municipality_id'],
            'phone' => $validated['phone'],
        ]);

        if (!$establishment->wasRecentlyCreated) {
            return redirect('/my-establishments/'.$establishment->id)
                ->with('status', __('Your account already has an establishment assigned.'));
        }

        return redirect('/my-establishments/'.$establishment->id);
    }
    public function showMap(Request $request){
        $establishment = Establishment::find($request->establishment_id);
        return view('addMap')->with('establishment', $establishment);
    }
    public function addMap(Request $request){
     
        $establishment = Establishment::find($request->establishment_id);
        
        $establishment->latitude = $request->latitude;
        $establishment->longitude = $request->longitude;
        $establishment->save();
        return redirect('/my-establishments/'.$establishment->id);
    }
    
    public function deleteEstablishment($establishmentId){
        $establishment = Establishment::find($establishmentId);
        $menus = DB::table('menus')->where('establishment_id',$establishmentId);
        foreach($menus as $menu){
            $this->deleteMenu($menu->id);
        }
        $establishment->delete();
    }
    
    
}
