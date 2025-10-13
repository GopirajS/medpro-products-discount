<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        $user =  Auth::user();
        $products = Product::with(['userMenuForUser' => function ($query) use ($user) {
            $query->where('user_id',$user->id);
        }])->get();

        // dd($products);
        // return view('home');
        // return view('User.base');
        return view('User.foodMenu.list',compact('products'));
    }
}
