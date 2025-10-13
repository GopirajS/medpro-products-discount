<?php

namespace App\Http\Controllers;

use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Stmt\Return_;

class UserAddressController extends Controller
{
     public function  listAddressPage(){

        $addresses = UserAddress::where('user_id',Auth::user()->id)->get();

        // dd($addresses);
        return view('User.address.list',compact('addresses'));
     }
     public function  addAddressformPage(){

        return view('User.address.form');

     }
     public function  saveNewAddress(Request $request){

        $request->validate([
             'address1' => 'required',
            //  'address2' => 'required',
             'postcode' => 'required|regex:/^\d{6}$/',
             'city' => 'required',
             'state' => 'required'
        ]);

        $userAddress =new UserAddress;
        $userAddress->user_id = Auth::user()->id;
        $userAddress->address1 = $request->address1;
        $userAddress->address2 = $request->address2;
        $userAddress->postcode = $request->postcode;
        $userAddress->city = $request->city;
        $userAddress->state = $request->state;
        $userAddress->save();

        return  redirect()->route('address.user.list.page');
        

     }
     public function  updateCategotAddress(){


     }
     public function  editAddressView($address){

        $address = UserAddress::where('user_id',Auth::user()->id)->where('id',$address)->first();

        // dd($address);
        return view('User.address.form',compact('address'));


     }
     public function  deleteAddress(){


     }
}
