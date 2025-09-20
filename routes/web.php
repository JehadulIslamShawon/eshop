<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\{ProductController,VariationController,ColorController,InventoryController,CartController, CouponController, CheckoutController, OrderController};



// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();
// frontend controller

Route::get('/', [App\Http\Controllers\FrontendController::class, 'index'])->name('index');
Route::get('/about', [App\Http\Controllers\FrontendController::class, 'about'])->name('about');
Route::get('/account', [App\Http\Controllers\FrontendController::class, 'account'])->name('account');
Route::get('/contact', [App\Http\Controllers\FrontendController::class, 'contact'])->name('contact');
Route::post('/contactpost', [App\Http\Controllers\FrontendController::class, 'contactpost'])->name('contactpost');
// details frontend controller
Route::get('/productdetails/{id}', [App\Http\Controllers\FrontendController::class, 'productdetails'])->name('productdetails');

// frontend controller end

// customer controller start

Route::post('/customerreg', [App\Http\Controllers\CustomerController::class, 'customerreg'])->name('customerreg');
Route::post('/customerlogin', [App\Http\Controllers\CustomerController::class, 'customerlogin'])->name('customerlogin');
Route::get('/resetpassword', [App\Http\Controllers\CustomerController::class, 'resetpassword'])->name('resetpassword');

// customer controller end


// home controller start

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/users', [App\Http\Controllers\HomeController::class, 'users'])->name('users');
Route::post('/adduser', [App\Http\Controllers\HomeController::class, 'adduser'])->name('adduser');
Route::get('/customer_contacts', [App\Http\Controllers\HomeController::class, 'customer_contacts'])->name('customer_contacts');

// home controller end
// profile controller start
Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'profile'])->name('profile');
Route::post('/profile/photo/upload', [App\Http\Controllers\ProfileController::class, 'profile_photo_upload']);
Route::post('/cover/photo/upload', [App\Http\Controllers\ProfileController::class, 'cover_photo_upload']);
Route::post('/password/change', [App\Http\Controllers\ProfileController::class, 'password_change']);
Route::get('/phone/number/verify', [App\Http\Controllers\ProfileController::class, 'phone_number_verify']);
Route::post('/code/confirm', [App\Http\Controllers\ProfileController::class, 'code_confirm']);



Route::get( 'logout','\App\Http\Controllers\Auth\LoginController@logout');



// for image intervention
// profile controller end

// category controller routes start
Route::resource('/category', CategoryController::class);

// category controller routes end
// product controller routes start
Route::resource('/product', ProductController::class);

// product controller routes end

// variation controller routes start
Route::resource('/variation', VariationController::class);
Route::get('/color', [ColorController::class,'index'])->name('color.index');

Route::get('/product/inventory/{id}', [InventoryController::class,'inventory'])->name('product.inventory');
Route::post('/product/inventory/store/{id}', [InventoryController::class,'inventory_store'])->name('product.inventory.store');
// variation controller routes end
// cart route start
Route::post('cart/{id}', [CartController::class,'cart'])->name('cart');
Route::post('cartupdate', [CartController::class,'cartupdate'])->name('cartupdate');
Route::get('cart_delete/{cart_delete_id}', [CartController::class,'cart_delete'])->name('cart_delete');
Route::get('cartview', [CartController::class,'cartview'])->name('cartview');
Route::get('applycoupon', [CartController::class,'applycoupon'])->name('applycoupon');

// cart route end

// coupon start

Route::get('coupon', [CouponController::class,'coupon'])->name('coupon');
Route::post('addcoupon', [CouponController::class,'addcoupon'])->name('addcoupon');
Route::get('coupondelete/{id}', [CouponController::class,'coupondelete'])->name('coupondelete');

// coupon end


// check out start
Route::get('/checkout', [CheckoutController::class, 'checkout'])->name('checkout');
Route::post('/order/store', [CheckoutController::class, 'order_store'])->name('order.store');
Route::get('/order/success', [CheckoutController::class, 'order_success'])->name('order.success');
// check out end



// order start
Route::get('/orders', [OrderController::class, 'orders'])->name('orders');
Route::post('/orders/status/{id}', [OrderController::class, 'order_status'])->name('order.status');
// order end
