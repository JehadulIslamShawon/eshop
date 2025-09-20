<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Size;
use Illuminate\Http\Request;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Http\UploadedFile;
use App\Models\ProductGallery;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         return view('layouts.dashboard.product.index',[
            'products'=>Product::all(),
            // 'categories'=>Category::all(),
        ]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('layouts.dashboard.product.create',[
            // 'categories' => Category::pluck('category_name','id'),
            'categories' => Category::get(['id','category_name']),
         ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //     $request->validate([
            //     'images'   => 'required|array|max:4', // Max 4 files in the array
            //     'images.*' => 'image|mimes:jpg,jpeg,png,gif|max:2048', // Each must be an image (max 2MB)
            // ]);

            $product= Product::create($request->except('_token','product_gal'));

        if($request->hasFile('product_gal'))
            {

                foreach($request->product_gal as $product_galleris)

                {
                    $fileName = time() . '_' . uniqid() . '.' . $product_galleris->getClientOriginalExtension();
                    // print_r($fileName);
                    $gall_image= Image::read($product_galleris)->resize(800,609);
                    $gall_image->save(base_path('public/uploads/product_gallery/'.$fileName),80);
                    // database upload
                    ProductGallery::create([
                        'multiimg' => $fileName,
                        'product_id' => $product->id,
                        'created_at' => Carbon::now(),
                    ]);
                };

        };
        // return back();

        // die();




        // image upload
         if ($request->hasFile('thumbnail')) {
            // echo Product::find($id)->category_photo;
            $new_name = $product->id. time() . "." . $request->file('thumbnail')->getClientOriginalExtension();
            $upload = $request->file('thumbnail');
            $image = Image::read($upload)->resize(800, 609);
            $image->save(base_path('public/uploads/thumbnail_photo/' . $new_name), 80);
            // product image upload end

            Product::find($product->id)->update([
            'thumbnail'=> $new_name,
        ]);
        }
        // image updated
        return redirect('product');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $categories = Category::get(['id','category_name']);
         return view('layouts.dashboard.product.show',compact('product','categories'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::get(['id','category_name']);
        $sizes = Size::where('user_id', auth()->id())->latest()->get();
        return view('layouts.dashboard.product.edit',compact('product','categories','sizes'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // $size = implode(",",$request->sizes);
        Product::find($id)->update([

            'name'=> $request->name,
            'category_id'=> $request->category_id,
            'purchase_price'=> $request->purchase_price,
            'regular_price'=> $request->regular_price,
            'discount_price'=> $request->discount_price,
            'short_description'=> $request->short_description,
            'long_description'=> $request->long_description,
            'additional_information'=> $request->additional_information,
            // 'sizes'=> $size,
            'updated_at'=> Carbon::now(),
        ]);
        // hasFile() method is used to check if a file was uploaded with the current HTTP request
        if ($request->hasFile('thumbnail')) {
            unlink(base_path('public/uploads/thumbnail_photo/' .Product::find($id)->thumbnail));
            $upload = $request->file('thumbnail');
        $image = Image::read($upload)->resize(800, 609);
        $new_name = $request->category_slag. time() . "." . $request->file('thumbnail')->getClientOriginalExtension();
        $image->save(base_path('public/uploads/thumbnail_photo/' . $new_name), 80);
            Product::find($id)->update([
            'thumbnail'=> $new_name,
        ]);
        }
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
         Product::find($product->id)->delete();
        return back();
    }
}



