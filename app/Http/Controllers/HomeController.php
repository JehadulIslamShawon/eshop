<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Str;
// use App\Http\Controllers\PostController;
use Illuminate\Support\Carbon;
use App\Models\Contact;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if(auth()->user()->role=="customer"){
             return view('frontend.customerDashboard');
        }else{
            return view('home');
        }

    }
    public function users()
    {
        $users=User::all();
        return view('layouts.dashboard.users', compact('users'));


    }


    public function adduser(Request $request)
    {
        // $random = Str::random(8);
        // return $random;
        $request->validate([
            'admin_email' => 'unique:App\Models\User,email',
        ]);

        // $request->validate([
        // 'admin_email' => 'unique:users,email',],
        // ['admin_email.unique' => 'Email not unique!',
        // ]);
            // echo "unique mail,okay";

             User::insert([
            'name'=>$request->admin_name,
            'email'=>$request->admin_email,
            'password'=> Str::random(8),
            'created_at'=> Carbon::now(),
            'role'=> 'admin',
        ]);
        return back();
        // return $request;
         // 'email' => 'unique:App\Models\User,email_address'
        //  'admin_email'=request->admin_name,

    }


      public function customer_contacts()
    {
        // $users=User::all();
        $contacts= Contact::all();
        // return $contacts;
        return view('layouts.dashboard.contacts', compact('contacts'));


    }


}




