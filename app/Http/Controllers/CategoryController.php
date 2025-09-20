<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\CategoryController;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
// use Illuminate\Support\Facades\Auth;
use Illuminate\Http\UploadedFile;



class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('layouts.dashboard.category.index',[
            'categories'=>Category::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layouts.dashboard.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // category image start
        $upload = $request->file('category_photo');
        $image = Image::read($upload)
            ->resize(200, 256);
        $new_name = $request->category_slag. time() . "." . $request->file('category_photo')->getClientOriginalExtension();


        $image->save(base_path('public/uploads/category_photo/' . $new_name), 80);
        // User::find(auth()->id())->update(
        //     [
        //         'category_photo' => $new_name,
        //     ]
        // );
        // category image end
        $str_slug = Str::slug($request->category_slag);
        Category::insert([
        'category_name'=>$request->category_name,
        'category_slag'=>$str_slug,
        'category_photo'=>$new_name,
        'created_at'=>Carbon::now(),
    ]);
    return redirect('category');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
        return view('layouts.dashboard.category.show',compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
        return view('layouts.dashboard.category.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // return $request;
        // return $id;
        // update code start
        Category::find($id)->update([
            'category_name'=> $request->category_name,
            'category_slag'=> $request->category_slag,
        ]);
        // update code end
        // return back();
        // hasFile() method is used to check if a file was uploaded with the current HTTP request
        if ($request->hasFile('category_photo')) {
            // echo Category::find($id)->category_photo;
            // unlink for category image delete in this file path and that name
            unlink(base_path('public/uploads/category_photo/' .Category::find($id)->category_photo));
            // category image upload
            $upload = $request->file('category_photo');
        $image = Image::read($upload)
            ->resize(200, 256);
        $new_name = $request->category_slag. time() . "." . $request->file('category_photo')->getClientOriginalExtension();
        $image->save(base_path('public/uploads/category_photo/' . $new_name), 80);
            // category image upload end
            Category::find($id)->update([
            'category_photo'=> $new_name,
        ]);
        }
        return back();


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //
        Category::find($category->id)->delete();
        return back();
    }
}







