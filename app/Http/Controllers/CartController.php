<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Coupon;
use Carbon\Carbon;

class CartController extends Controller
{

    public function cartview(Request $request) {
          $discount = 0;
        $type = '';
        $msg = ''; // <-- define it at the top
         return view('frontend.cartview', [
        'msg' => $msg,
        'discount' => $discount,
        'type' => $type,
        ]);


    }

      public function cart(request $request ,$id)
    {
        // dd($request->all());

        Cart::insert([
        'customer_id' => Auth::id(),
        'product_id' => $id,
        'color_id'=> $request->cart_color_id,
        'size_id'=> $request->cart_size_id,
        'quantity'=> $request->cart_quantity,
        'created_at'=> Carbon::now(),
        ]);
        return back();
    }

    public function cart_delete($cart_delete_id) {
       Cart::find($cart_delete_id)->delete();
       return back();
    }


     public function cartupdate(Request $request) {
        foreach($request->update_quantity as $cart_id => $cart_quantity){
            Cart::find($cart_id)->update([
                'quantity' => $cart_quantity-1,
            ]);
            return back();
        }
    }


     public function applycoupon(Request $request) {
        $coupon_name = $request->coupon_name;
        $discount = 0;
        $type = '';
        $msg = ''; // <-- define it at the top

        if (Coupon::where('coupon_name', $coupon_name)->exists()) {
        // Coupon is valid
        $coupon = Coupon::where('coupon_name', $coupon_name)->first();

        $discount = $coupon->coupon_discount;
        $type = $coupon->type;

        $msg = "Coupon applied successfully!";
        } else {
        // Coupon invalid
        $msg = "Invalid coupon code. Please try again.";
        }

        return view('frontend.cartview', [
        'msg' => $msg,
        'discount' => $discount,
        'type' => $type,
        ]);
    }



};
