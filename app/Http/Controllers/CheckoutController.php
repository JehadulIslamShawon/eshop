<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class CheckoutController extends Controller
{

     public function checkout()
    {
        $carts = Cart::where('customer_id',auth()->id())->get();
        return view('frontend.checkout',[
            'cart' => $carts,
        ]);
    }
    public function order_store(Request $request){
        // return $request;
        // print_r($request->all());
        $order_unique_id = uniqid();
        if($request->payment_method ==1){
              Order::insert([
            'customer_id' => Auth::id(),
            'order_id' => $order_unique_id,
            'name' => $request->name,
            'email' => $request->email,
            'company' => $request->company,
            'phone' => $request->phone,
            'country' => $request->country,
            'city' => $request->city,
            'address' => $request->address,
            'notes' => $request->notes,
            'payment_method' => $request->payment_method,
            'subtotal' => $request->subtotal,
            'discount' => $request->discount,
            'charge' => $request->charge,
            'total' => $request->total+$request->charge,
            'created_at' => Carbon::now(),
        ]);
        $carts = Cart::where('customer_id', Auth::id())->get();
        foreach($carts as $cart){
            OrderProduct::insert([
             'customer_id' => Auth::id(),
             'order_id' => $order_unique_id,
             'product_id' => $cart->product_id,
             'color_id' => $cart->color_id,
             'size_id' => $cart->size_id,
             'quantity' => $cart->quantity,
             'created_at' => Carbon::now(),
        ]);
        }
        return redirect()->route('order.success');

        }
        else{
            echo "ssl commerze";
        }


    }
    public function order_success(){
        return view('frontend.orderSuccess');
    }
}
