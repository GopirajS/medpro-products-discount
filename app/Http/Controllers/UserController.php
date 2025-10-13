<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\UserMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function viewOrderHistory(){


        return view('User.order_history');
    }

    public function listUserPage(){

        $users = User::where('role',1)->get();
                return view('Admin.users.list',compact('users'));

    }

    public function mainViewUser($user){

        $user = User::with('user_munu')->find($user);

        if(!$user){

            return redirect()->route('users.admin.list.page');

        }

        $products = Product::with(['userMenuForUser' => function ($query) use ($user) {

            $query->where('user_id', $user->id);
        }])->get();

        $UserOrderHisorty = Order::where('status',1)->where('user_id',$user->id) ->orderBy('created_at', 'desc')->get();

        return view('Admin.users.main_view',compact('products','user','UserOrderHisorty'));
    }

  


    public function editFormUserMenuItem($productId,$userId){


        $user = User::with('user_munu')->find($userId);

        if(!$user){
            return redirect()->route('users.admin.list.page');
        }
        $Product = Product::with(['userMenuForUser' => function ($query) use ($user) {

            $query->where('user_id', $user->id);
        }])->find($productId);


        if(!$Product){


        }


        return view('Admin.users.edit',compact('Product'));

    }

    public function saveUserProductSalePrice(Request $request){



        // dd($request);
        $request->validate([
            'sale_price' => 'required',
            'user_id' => 'required',
            'product_id' => 'required',
        ]);

       $user_menu = UserMenu::where('user_id',$request->user_id)->where('product_id',$request->product_id)->first();
       $user_menu->sale_price = $request->sale_price;
       $user_menu->save();



       return redirect()->route('users.admin.main.view.page',['user'=>$request->user_id]);
    }


    public function viewFoodMenu(){

        $authId =Auth::user()->id;

        $user = User::with('user_munu')->find($authId);

        if(!$user){
            return redirect()->route('users.admin.list.page');
        }

        // $products = Product::with(['userMenuForUser' => function ($query) use ($user) {

        //     $query->where('user_id', $user->id);
        // }])->get();

        $categories = Category::all();


        // return view('User.foodMenu.list',compact('products','categories'));
        return view('User.foodMenu.list',compact('categories'));

    }

}
