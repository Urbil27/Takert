<?php

namespace App\Http\Controllers\Subscriptions;

use App\Models\Plans;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SubscriptionController extends Controller
{
    public function index() {
        $plans = Plans::get();

        return view('subscriptions.plans', compact('plans'));
    }
    public function cancelSubscription(Request $request){
        $user = Auth::user();
        $userPasswordHash = $user->password;
        $password = $request->password;
        if(Hash::check($password, $userPasswordHash)){

            $user->subscription('default')->cancelNow();

        }

    }
}
