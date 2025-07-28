<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;




// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();
// frontend controller

Route::get('/', [App\Http\Controllers\FrontendController::class, 'index'])->name('index');
Route::get('/about', [App\Http\Controllers\FrontendController::class, 'about'])->name('about');
Route::get('/account', [App\Http\Controllers\FrontendController::class, 'account'])->name('account');

// frontend controller end

// customer controller start

Route::post('/customerreg', [App\Http\Controllers\CustomerController::class, 'customerreg'])->name('customerreg');
Route::post('/customerlogin', [App\Http\Controllers\CustomerController::class, 'customerlogin'])->name('customerlogin');

// customer controller end


// home controller start

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// home controller end
// profile controller start
Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'profile'])->name('profile');
Route::post('/profile/photo/upload', [App\Http\Controllers\ProfileController::class, 'profile_photo_upload']);
Route::post('/cover/photo/upload', [App\Http\Controllers\ProfileController::class, 'cover_photo_upload']);
Route::post('/password/change', [App\Http\Controllers\ProfileController::class, 'password_change']);
Route::get('/phone/number/verify', [App\Http\Controllers\ProfileController::class, 'phone_number_verify']);
Route::post('/code/confirm', [App\Http\Controllers\ProfileController::class, 'code_confirm']);


// for image intervention
// profile controller end


