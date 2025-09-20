<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Carbon;
// use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth;

// use Illuminate\Auth\Events\Attempting;
// use Illuminate\Container\Attributes\Attempting;

class CustomerController extends Controller
{
    public function customerreg(Request $request)
    {
        // validation code for capcha and other start
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone_number' => 'required',
            'password' => 'required',
            'g-recaptcha-response' => 'required|captcha'
        ]);
        // validation code for capcha and other end
        // return $request;
        User::insert([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => bcrypt($request->password),
            'role' => 'customer',
            'created_at' => Carbon::now(),
        ]);
        return back()->with('customer_reg_success', 'you are registered successfully');
    }

    public function customerlogin(Request $request)
    {
        // return $request;
        // echo $request->email;
        // echo $request->password;
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect('home');
        } else {
            echo "email ar password didnt get";
        }
    }

    // reset password
    public function resetpassword(Request $request) {
        // echo "password chnage krte ascho?";
        return redirect('password/reset');
    }
}
