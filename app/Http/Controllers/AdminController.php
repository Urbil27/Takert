<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plans;
use App\Models\User;
use App\Models\Establecimiento;
use App\Models\Carta;
class AdminController extends Controller
{
    public function showAdminConsole(){
        $plans = Plans::all();
        $users = User::all();
        $establishments = Establecimiento::all();
        $menus = Carta::all();
        return view('admin.console')->with('plans', $plans)->with('users', $users)->with('establishments', $establishments);
    } 

    public function showUserEditor(Request $request){
        $user = User::find($request->userId);
        return view('admin.userEditor')->with('user',$user);
    }

    public function showUserBanTool(Request $request){
        $user = User::find($request->userId);
        return view('admin.userBanTool')->with('user',$user);

    }
    public function showGiftTool(Request $request){
        $user = User::find($request->userId);
        return view('admin.giftTool')->with('user',$user);

    }
    
}
