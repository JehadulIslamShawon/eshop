<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use App\Http\Controllers\CategoryController;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductGallery;
use App\Models\Contact;
use App\Models\Inventory;

use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class FrontendController extends Controller
{
     public function index()
    {
        return view('frontend.index', [
            'categories' => Category::all(),
            'products' => Product::latest()->get(),
        ]);
    }
     public function productdetails($id)
    {
        $products= Product::findOrFail($id);
        // $sizes = explode(",",$products->sizes);
        $inventory= Inventory::where('product_id', $id)->get();
        $product_gallery= ProductGallery::where('product_id', $id)->get();
        $relatedProducts = Product::where('category_id', $products->category_id)->where('id', '!=', $id)->get();
        return view('frontend.product_details',[
            'products' => $products,
            'relatedProducts' => $relatedProducts,
            // 'sizes' => $sizes,
            'inventory' => $inventory,
            'product_gallery' => $product_gallery,
        ]);

        // return $products;
        // return $relatedProducts;
        // echo $id;
    }
     public function about()
    {
        return view('frontend.about');
    }
     public function account()
    {
        return view('frontend.account');
    }
     public function contact()
    {
        return view('frontend.contact');
    }
     public function contactpost(Request $request)
    {
        // Validate the form data
        $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
        ], [
            // for error custom message show
        'name.required' => 'Please enter your name.',
        'name.string' => 'Name must be a valid string.',
        'name.max' => 'Name can\'t be longer than 255 characters.',

        'email.required' => 'Email is required.',
        'email.email' => 'Please enter a valid email address.',
        'email.max' => 'Email can\'t be longer than 255 characters.',

        'subject.required' => 'Subject is required.',
        'subject.string' => 'Subject must be a valid string.',
        'subject.max' => 'Subject can\'t be longer than 255 characters.',

        'message.required' => 'Message cannot be empty.',
        'message.string' => 'Message must be a valid string.',
            ]);

         // Insert into database
       Contact::create([
        'name' => $request->name,
        'email' => $request->email,
        'subject' => $request->subject,
        'message' => $request->message,
    ]);

        // return $request->except('_token');
        Mail::to($request->email)->send(new ContactMail($request->except('_token')));
        return back()->with('contact_sent',"Dear $request->name sir, please check your mail");
        // return $request;
    }
}

