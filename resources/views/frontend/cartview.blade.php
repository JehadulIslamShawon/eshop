@extends('layouts.frontendmaster')
@section('content')
    <!-- cart_section - start
                        ================================================== -->
    <section class="cart_section section_space">
        <div class="container">

            <div class="cart_table">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th class="text-center">Price</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalfrtotal = 0;
                        @endphp
                        @foreach (App\Models\Cart::where('customer_id', Auth::id())->get() as $cart)
                            @php
                                $total = 0;
                            @endphp
                            <tr>
                                <td>
                                    <div class="cart_product">
                                        <img src="{{ asset('uploads/thumbnail_photo') }}/{{ $cart->rel_to_product->thumbnail }}"
                                            alt="image_not_found">
                                        <h3><a href="#">{{ $cart->rel_to_product->name }}</a></h3>
                                    </div>
                                </td>
                                @if ($cart->rel_to_product->discount_price)
                                    <td class="text-center"><span
                                            class="price_text">&#2547;{{ $cart->rel_to_product->discount_price }}</span>
                                    </td>
                                @else
                                    <td class="text-center"><span
                                            class="price_text">&#2547;{{ $cart->rel_to_product->regular_price }}</span></td>
                                @endif

                                <td class="text-center">
                                    <form action="#">
                                        <div class="quantity_input">
                                            <button type="button" class="input_number_decrement">
                                                <i class="fal fa-minus"></i>
                                            </button>
                                            <input class="input_number" type="text" value="{{ $cart->quantity }}" />
                                            <button type="button" class="input_number_increment">
                                                <i class="fal fa-plus"></i>
                                            </button>
                                        </div>
                                    </form>
                                </td>
                                @if ($cart->rel_to_product->discount_price)
                                    @php
                                        $total += $cart->rel_to_product->discount_price * $cart->quantity;
                                        $totalfrtotal += $cart->rel_to_product->discount_price * $cart->quantity;
                                    @endphp
                                @else
                                    @php
                                        $total += $cart->rel_to_product->regular_price * $cart->quantity;
                                        $totalfrtotal += $cart->rel_to_product->regular_price * $cart->quantity;
                                    @endphp
                                @endif

                                <td class="text-center"><span class="price_text">&#2547;{{ $total }}</span></td>
                                <td class="text-center"><a href="{{ route('cart_delete', $cart->id) }}" type="button"
                                        class="remove_btn"><i class="fal fa-trash-alt"></i></a></td>
                            </tr>
                        @endforeach


                    </tbody>
                </table>
            </div>

            <div class="cart_btns_wrap">
                <div class="row">
                    <div class="col col-lg-6">

                        @if ($msg)
                            <div class="alert {{ $discount > 0 ? 'alert-success' : 'alert-danger' }}">
                                {{ $msg }}
                            </div>
                        @endif

                        <form action="{{ route('applycoupon') }}" method="get">
                            <div class="coupon_form form_item mb-0">
                                <input type="text" name="coupon_name" placeholder="Coupon Code...">
                                <button type="submit" class="btn btn_dark">Apply Coupon</button>
                                <div class="info_icon">
                                    <i class="fas fa-info-circle" data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="Your Info Here"></i>
                                </div>
                            </div>
                        </form>
                    </div>


                       {{-- coupon discount php start  --}}
                    @php
                        $subtotal = 0;
                        $coupon_discount =0;

                        if ($type == 2) {
                            $coupon_discount = $totalfrtotal * ($discount / 100);
                            $subtotal = $totalfrtotal - $coupon_discount;

                        } else {
                            $subtotal = $totalfrtotal - $discount;
                            $coupon_discount= $discount;
                        }
                    @endphp
                    {{-- coupon discount php end  --}}

                    <div class="col col-lg-6">
                        <form action="{{ route('cartupdate') }}" method="post">
                            @csrf
                            <input class="input_number" hidden name="update_quantity[{{ $cart->id }}]"
                            value="{{ $cart->quantity }}" />
                            <ul class="btns_group ul_li_right">
                                <li><button class="btn border_black">Update Cart</button></li>
                            {{-- </ul> --}}
                            </form>

                            {{-- <ul class="btns_group ul_li_right"> --}}
                                @php
                                    session([
                                        'coupon_discount' => $coupon_discount,
                            ]);
                                @endphp
                            <li><a class="btn btn_dark" href="{{ route('checkout') }}">Prceed To Checkout</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row">
                {{-- <div class="col col-lg-6">
                    <div class="calculate_shipping">
                        <h3 class="wrap_title">Calculate Shipping <span class="icon"><i
                                    class="far fa-arrow-up"></i></span></h3>
                        <form action="#">
                            <div class="select_option clearfix">
                                <select>
                                    <option value="">Select Your Option</option>
                                    <option value="1">Inside City</option>
                                    <option value="2">Outside City</option>
                                </select>
                            </div>
                            <br>
                            <button type="submit" class="btn btn_primary rounded-pill">Update Total</button>
                        </form>
                    </div>
                </div> --}}

                <div class="col col-lg-8">


                    <div class="cart_total_table">
                        <h3 class="wrap_title">Cart Totals</h3>
                        <ul class="ul_li_block">
                            <li>
                                <span>Cart total</span>
                                <span>&#2547;{{ $totalfrtotal }}</span>
                            </li>
                            <li>
                                <span>Coupon Discount</span>
                                <span>&#2547;{{ $coupon_discount }}</span>
                            </li>
                            <li>
                                <span>Cart Subtotal</span>
                                <span>&#2547;{{ $subtotal }}</span>
                            </li>
                            <li>
                                <span>Delivery Charge</span>
                                <span>&#2547;100</span>
                            </li>
                            <li>
                                <span>Order Total</span>
                                <span class="total_price">&#2547;{{ $subtotal + 100 }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- cart_section - end
                        ================================================== -->
@endsection
