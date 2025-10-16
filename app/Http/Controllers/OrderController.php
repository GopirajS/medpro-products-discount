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

    public function __construct()
    {
        $this->middleware('auth');
        // $this->twilioService = $twilioService;
    }



    public function proccessOrder(Request $request)
    {


        $request->validate([
            'product_quantities' => 'required',
        ]);

        // $userAddress = UserAddress::where('user_id', Auth::user()->id)->first();

        // if (!$userAddress) {
        //     return redirect()->route('address.user.form.page');
        // }

        $AuthUserId = Auth::user()->id;

        $data = json_decode($request->product_quantities, true);

        $data = array_filter($data, function ($value) {
            return $value != 0;
        });


        $keys = array_keys($data);

        foreach ($keys as $key) {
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
        $order->user_id = $AuthUserId;
        $order->product_count = $productCount;
        $order->items_count = $quantityCount;
        $order->status = 0;  // 0 - draft order
        $order->save();
        $order->payment_status = 0;

        $totalPrice = 0;

        foreach ($data as $productId => $qty) {
            $product = Product::find($productId);

            if (!$product) continue;

            $salePrice = $product->max_sale_price; 
            $discountAmount = 0;

            if ($product->discount == 1) {
                if ($product->discount_type == 'amount') {
                    $discountAmount = $product->discount_amount; 
                } elseif ($product->discount_type == 'percentage') {
                    $discountAmount = ($salePrice * $product->discount_amount) / 100; 
                }
            }

            $finalPrice = $salePrice - $discountAmount;

            $subTotal = $finalPrice * $qty;

            $orderItem = new OrderItem;
            $orderItem->order_id = $order->id;
            $orderItem->product_id = $product->id;
            $orderItem->sub_total = $subTotal;
            $orderItem->quantity = $qty;
            $orderItem->sale_price = $salePrice;
            $orderItem->mrp = $salePrice;
            $orderItem->save();

            $totalPrice += $subTotal;
        }

        // Update order total price
        $order->total_price = $totalPrice;
        $order->save();


        $order = Order::with('getOrderItems')->find($order->id);

        $response['url'] = route('order.checkout', ['order' => $order]);
        return response()->json($response);
    }

    public function orderConfrom(Request $request)
    {

        $request->validate([
            'address_id' => 'required',
            'order_number' => 'required',
        ]);

        $order = Order::find($request->order_number);

        $order->address_id = $request->address_id;
        $order->status = 1;
        $order->save();

        return redirect()->route('history.order');
    }


    public function checkout(Order $order)
    {

        $userAddresses = UserAddress::where('user_id', Auth::user()->id)->get();
        return view('User.order.pre_checkout', compact('order', 'userAddresses'));
    }
}
