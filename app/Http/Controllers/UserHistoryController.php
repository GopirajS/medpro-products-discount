<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserHistoryController extends Controller
{


    public function list(){

        $authUser = Auth::user()->id;


        $UserOrderHisorty = Order::where('user_id', $authUser)->where('status',1) ->orderBy('created_at', 'desc')->get();


        return view('User.history.list',compact('UserOrderHisorty'));

    }

    public function orderHistoryView($orderId){

        $authUser = Auth::user()->id;

        $order = Order::with('getOrderItems')->where('user_id',$authUser)->where('id',$orderId)->first();


        if(!$order){

            return redirect()->back();
        }


        return view('User.history.view',compact('order'));

    }


    // admin site funtion

       public function listOrdersPage(){

        $UserOrderHisorty = Order::where('status',1)->orderBy('created_at', 'desc')->get();

        return  view('Admin.orders.list',compact('UserOrderHisorty'));
       }
       public function orderHistoryViewAdmin($orderId){


        $order = Order::with('getOrderItems')->where('status',1)->where('id',$orderId)->first();

        return view('Admin.orders.view',compact('order'));
       }
       public function updateOrders(){


       }
       public function editOrdersView(){


       }
       public function deleteOrders(){


       }

       public function editOrderViewPage($orderId){


        $order = Order::where('id',$orderId)->first();
        return view('Admin.orders.edit',compact('order'));
       }


       public function updateOrderPaymenStatus(Request $request){


        $order = Order::find($request->orderId);

        $order->payment_status = 1;
        $order->save();

        return redirect()->back();
       }

       public function invoiceOrder($orderId){

        $order = Order::with('getOrderItems')->find($orderId);


        return view('Admin.orders.invoice',compact('order'));

       }

    }
