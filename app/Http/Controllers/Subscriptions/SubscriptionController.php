<?php

namespace App\Http\Controllers\Subscriptions;

use App\Models\Plans;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SubscriptionController extends Controller
{
    public function index() {
        $plans = Plans::get();

        return view('subscriptions.plans', compact('plans'));
    }
    public function checkAndCancelSubscription(Request $request){
        $user = Auth::user();
        $userPasswordHash = $user->password;
        $password = $request->password;
        if(Hash::check($passworda, $userPasswordHash)){

            $this->cancelSubscription($user);
            return view('subscriptions.unsubscription');
        }
    }
    public function cancelSubscription(User $user){

        $user->subscription('default')->cancelNow();

    }
}
