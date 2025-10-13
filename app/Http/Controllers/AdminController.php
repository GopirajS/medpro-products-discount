<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{

    public function adminLogout(){

        Auth::logout();
        return redirect('/login');
    }
    public function viewDashboad(Request $request){


        $orders =count(Order::where('status','1')->get());

        $users = count(User::all()); 

        
// dd('hi');
        return view('Admin.dashboard',compact('orders','users'));

    }
}
