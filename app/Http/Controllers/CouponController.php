<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;
use Illuminate\Support\Carbon;

class CouponController extends Controller
{
    public function coupon(){

        return view('layouts.dashboard.coupon',[
             'couponn'=>Coupon::all(),
        ]);
    }
    public function addcoupon(Request $request){
        // return $request;
        Coupon::insert([
            'coupon_name' => $request->coupon_name,
            'type' => $request->type,
            'coupon_discount' => $request->coupon_discount,
            'coupon_date' => $request->coupon_date,
            'created_at' => Carbon::now(),
        ]);
        return back();
    }
     public function coupondelete($id) {
        // return $id;
       Coupon::find($id)->delete();
       return back();
    }

}
