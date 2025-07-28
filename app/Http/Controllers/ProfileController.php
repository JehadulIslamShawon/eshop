<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Format;
use Intervention\Image\Laravel\Facades\Image;
use App\Models\Verification; // or correct namespace
use Illuminate\Support\Carbon;


class ProfileController extends Controller
{
    // profile controller start
    public function profile()
    {
         if (Verification::where('user_id', auth()->user()->id)->exists()) {
            if (Verification::where('user_id', auth()->user()->id)->first()->status) {
            $verification_status = true;
            }
            else{
            $verification_status = false;
            }
    }
    else{
        $verification_status = false;
    }
        return view('layouts/dashboard/profile/index', compact('verification_status'));
    }



    // upload profile image

    public function profile_photo_upload(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|image',
        ]);


        $upload = $request->file('profile_photo');
        $image = Image::read($upload)
            ->resize(300, 300);
        $new_name = Auth::user()->id . "." . $request->file('profile_photo')->getClientOriginalExtension();


        $image->save(base_path('public/uploads/profile_photo/' . $new_name), 80);
        User::find(auth()->id())->update(
            [
                'profile_photo' => $new_name,
            ]
        );
        return back();
    }




    // upload cover image

    public function cover_photo_upload(Request $request)
    {
        $request->validate([
            'cover_photo' => 'required|image|max:2048',
        ]);


        $upload = $request->file('cover_photo');
        $image = Image::read($upload)
            ->resize(1000, 400);
        $new_name = Auth::user()->id . "." . $request->file('cover_photo')->getClientOriginalExtension();


        $image->save(base_path('public/uploads/cover_photo/' . $new_name), 80);
        User::find(auth()->id())->update(
            [
                'cover_photo' => $new_name,
            ]
        );
        return back();
    }





    // password change

    public function password_change(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => ['required','string', 'min:8'],
            'confirm_password' => 'required|same:new_password',
        ]);
        // eikhane new password e giye confirmed dileo hobe or confirmed e same:new_password dileo hobe ,2 tae password matching er jnnw
        // return $request;
        // echo bcrypt($request->old_password);
        Hash::check($request->old_password, Auth::user()->password);
        if (Hash::check($request->old_password, Auth::user()->password)) {
            Auth::user()->update([
                'password' => Hash::make($request->new_password)
            ]);

            return back()->with('success', 'Your password has been changed successfully.');

        } else {
            return back()->with('failed', 'Your old password does not match.');
        }
    }




 // phone number verify

    public function phone_number_verify()
    {
        // echo auth()->user()->phone_number."<br>";
        // echo auth()->user()->id."<br>";
        // $random = Str::random(4);
        // $string = Str::upper(Str::random(4));
        // echo $string."<br>";
        // $random= rand(1000,9999);
        // echo $random;


        $random= rand(1000,9999);

    $url = "http://bulksmsbd.net/api/smsapi";
    $api_key = "MRvqBuX3mk2gH684Jjdo" ;
    $senderid = auth()->user()->id;
    $number = auth()->user()->phone_number;
    $message = "Hello,".auth()->user()->name."for testing purpose".$random;

    $data = [
        "api_key" => $api_key,
        "senderid" => $senderid,
        "number" => $number,
        "message" => $message
    ];
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $smsresult = curl_exec($ch);
$p = explode("|",$smsresult);
$sendstatus = $p[0];
    Verification::insert([
        'user_id'=>auth()->user()->id,
        'phone_number'=>$number,
        'code'=>$random,
        'created_at'=>Carbon::now(),
    ]);
    return back()->with('opt_success','Three Digit Code Send to Your Number');
    }

    //  Phone Number Verify
    public function code_confirm(Request $request){

         if ($request->code==Verification::where('user_id', auth()->user()->id)->first()->code) {
              Verification::where('user_id', auth()->user()->id)->update([
            'status'=>true,
    ]);
        return back()->with('opt_match','Varification Completed');
    }
    else{
        return back()->with('opt_doesnot_match','OTP does not match');
    }
    }





// phone number verify


}
