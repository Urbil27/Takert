<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plans;

class PlanController extends Controller
{
    public function create(Request $request){
        $plan = new Plans();
        $plan->title = $request->title;
        $plan->identifier = $request->identifier;
        $plan->stripe_id = $request->stripe_id;
        $plan->save();
        return redirect('/admin/console');
    }
    public function delete(Request $request){
        $plan = Plans::find($request->id);
        if($request->title == $plan->title){
            $plan->delete();
        }
        return redirect('/admin/console');
    }
    public function edit(Request $request){
        $plan = Plans::find($request->id);
        if($request->title == $plan->title){
            $plan->title = $request->title;
            $plan->identifier = $request->identifier;
            $plan->stripe_id = $request->stripe_id;
            $plan->save();
        }
        return redirect('/admin/console');
    }
}
