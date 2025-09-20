<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function orders(){
        $orders = Order::all();
        return view('layouts.dashboard.orders.index',[
            'order' => $orders,
        ]);
    }
    public function order_status(Request $request, $id){
        // return $id;
        // return $request;
        Order::find($id)->update([
            'status' => $request->status,
        ]);
        return back();
    }
}
