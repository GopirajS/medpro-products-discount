<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Services\TwilioService;

class OrderController extends Controller
{

    protected $twilioService;

    public function __construct(TwilioService $twilioService)
    {
        $this->middleware('auth');
        
        $this->twilioService = $twilioService;
    }



    public function proccessOrder(Request $request){



    //     product_ids" => array:3 [▶]
    //   "product_quantities" => "{"10":1,"11":1,"15":1}"

     // dd($request)
     $request->validate([
        'product_ids' => 'required',
        'product_quantities' => 'required',
    ]);

    $userAddress = UserAddress::where('user_id',Auth::user()->id)->first();

    if(!$userAddress){

       return redirect()->route('address.user.form.page');

    }

    $AuthUserId = Auth::user()->id;

        $data = json_decode($request->product_quantities, true);

        $data = array_filter($data, function($value) {
            return $value != 0;
        });

        $keys = array_keys($data);

        // check product id exist or not 

        foreach($keys as $key){
            $product = Product::find($key);
            if (!$product) {
                return response()->json(['message' => "Product not found {{$key}}"], 404);
            }
        }


        $productCount = 0; // Count of unique product IDs
        $quantityCount = 0; // Total quantity count
        foreach ($data as $productId => $quantity) {
            $productCount++;
            $quantityCount += $quantity; 
        }


        $order = new Order;

        $order->user_id =$AuthUserId;
        // $order->address_id = 0;
        $order->product_count =$productCount;
        $order->items_count = $quantityCount;
        $order->status = 0;  // 0 - draft order
        $order->save();
        $order->payment_status = 0 ;

        $totalPrice =  0;

        foreach($data as $productId => $qty){

            $product = Product::with(['userMenuForUser' => function ($query) use ($AuthUserId) {
                $query->where('user_id',$AuthUserId);
            },'vendor_menu'])->where('id',$productId)->first();


             $orderItem = new OrderItem;
             $orderItem->order_id =$order->id;
             $orderItem->product_id =$product->id;
             $orderItem->sub_total =$product->userMenuForUser->sale_price * $qty;
             $orderItem->quantity =$qty;
             $orderItem->sale_price =$product->userMenuForUser->sale_price;
             $orderItem->ventore_price =$product->vendor_menu->vendor_price;
             $orderItem->mrp =$product->max_sale_price;
             $orderItem->save();

             $totalPrice +=  $orderItem->sub_total;
       
        }

        $order->total_price = $totalPrice;
        $order->save();

        // return view()

        // dd($order);

        $userAddresses = UserAddress::where('user_id',Auth::user()->id)->get();

        $order = Order::with('getOrderItems')->find($order->id);

        return view('User.order.pre_checkout',compact('order','userAddresses'));

    }

    public function orderConfrom(Request $request){
        $request->validate([
            'address_id' => 'required',
            'order_number' => 'required',
        ]);

        $order = Order::find($request->order_number);

        $order->address_id =$request->address_id;
        $order->status = 1;
        $order->save();

        // $adminPhoneNumber = '8778582299'; // Replace with the admin's phone number
        // $message = 'Orderhas been completed!';
        // $this->twilioService->sendWhatsAppMessage($adminPhoneNumber, $message);

        return redirect()->route('history.order');

        
       
    }


    //  Admin Funtions



    public function adminViewOrders(){


        dd('hi');
    }
}
