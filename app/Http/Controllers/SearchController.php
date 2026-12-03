<?php

namespace App\Http\Controllers;
use App\Models\Establishment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function searchRestaurants(Request $request){
        $establishments = DB::table('establishments')->where('province_id', $request->province_id)->where('municipality_id', $request->municipality_id)->get();
        return view('searchResults')->with('establishments', $establishments);
    }
}
