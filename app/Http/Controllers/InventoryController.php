<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\Size;
use App\Models\Color;
use Illuminate\Support\Carbon;

class InventoryController extends Controller
{
     public function inventory($id) {
        // echo "HI, i am inventory controller and my id is $id";
        $products = Product::find($id);
        $size = Size::all();
        $color = Color::all();
        $inventory = Inventory::where('product_id', $id)->get();
        return view('layouts.dashboard.product.inventory',[
            'products' => $products,
            'size' => $size,
            'inventory' => $inventory,
            'color' => $color,
        ]);

    }
     public function inventory_store(Request $request, $id) {
        // echo $id;
        // return $request;
        $size_id = implode(",",$request->size_id);
        Inventory::insert([
            'product_id' => $id,
            'color_id' => $request->color_id,
            'size_id' => $size_id,
            'quantity' => $request->quantity,
            'created_at' => Carbon::now(),


        ]);
        return back();


    }
}
