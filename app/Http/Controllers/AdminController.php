<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plans;
use App\Models\User;
class AdminController extends Controller
{
    public function showAdminConsole(){
        $plans = Plans::all();
        $users = User::all();
        return view('admin.console')->with('plans', $plans)->with('users', $users);
    } 

    public function showUserEditor(Request $request){
        $user = User::find($request->userId);
        return view('admin.userEditor')->with('user',$user);
    }

    public function showUserBanTool(Request $request){
        $user = User::find($request->userId);
        return view('admin.userBanTool')->with('user',$user);

    }
}
