@extends('layouts.frontendmaster')



@section('content')


    <!-- breadcrumb_section - start
                        ================================================== -->
    <div class="breadcrumb_section">
        <div class="container">
            <ul class="breadcrumb_nav ul_li">
                <li><a href="{{ route('index') }}">Home</a></li>
                <li>Login/Register</li>
            </ul>
        </div>
    </div>
    <!-- breadcrumb_section - end
                        ================================================== -->

    <!-- register_section - start
                        ================================================== -->
    <section class="register_section section_space">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <ul class="nav register_tabnav ul_li_center" role="tablist">
                        <li role="presentation">
                            <button data-bs-toggle="tab" data-bs-target="#signin_tab" type="button" role="tab"
                                aria-controls="signin_tab" aria-selected="false">Sign In</button>
                        </li>
                        <li role="presentation">
                            <button class="active" data-bs-toggle="tab" data-bs-target="#signup_tab" type="button"
                                role="tab" aria-controls="signup_tab" aria-selected="true">Register</button>
                        </li>
                    </ul>

                    <div class="register_wrap tab-content">
                        {{-- sign in code start  --}}
                        <div class="tab-pane fade" id="signin_tab" role="tabpanel">
                            <form action="{{ route('customerlogin') }}" method="POST">
                                @csrf
                                <div class="form_item_wrap">
                                    <h3 class="input_title">Email*</h3>
                                    <div class="form_item">
                                        <label for="username_input"><i class="fas fa-user"></i></label>
                                        <input id="username_input" type="email" name="email" placeholder="Email">
                                    </div>
                                </div>

                                <div class="form_item_wrap">
                                    <h3 class="input_title">Password*</h3>
                                    <div class="form_item">
                                        <label for="password_input"><i class="fas fa-lock"></i></label>
                                        <input id="password_input" type="password" name="password" placeholder="Password">
                                    </div>
                                    <div class="checkbox_item">
                                        <input id="remember_checkbox" type="checkbox"name="remember">
                                        <label for="remember_checkbox">Remember Me</label>
                                    </div>
                                </div>

                                <div class="form_item_wrap">
                                    <button type="submit" class="btn btn_primary">Sign In</button>
                                </div>
                            </form>
                            <div class="form_item_wrap text-sm-end">
                                @if (Route::has('password.request'))
                                    <a class=""
                                        href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}?</a>
                                @endif
                            </div>
                        </div>


                        {{-- Registration part start  --}}


                        <div class="tab-pane fade show active" id="signup_tab" role="tabpanel">
                            <form action="{{ route('customerreg') }}" method="POST">
                                @csrf
                                <div class="form_item_wrap">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    <h3 class="input_title">Name*</h3>
                                    <div class="form_item">
                                        <label for="username_input2"><i class="fas fa-user"></i></label>
                                        <input id="username_input2" type="text" name="name" placeholder="Name">
                                    </div>
                                </div>

                                <div class="form_item_wrap">
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    <h3 class="input_title">Email*</h3>
                                    <div class="form_item">
                                        <label for="email_input"><i class="fas fa-envelope"></i></label>
                                        <input id="email_input" type="email" name="email" placeholder="Email">
                                    </div>
                                </div>

                                <div class="form_item_wrap">
                                    @error('phone_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    <h3 class="input_title">Number*</h3>
                                    <div class="form_item">
                                        <label for="password_input2"><i class="fas fa-phone"></i></label>
                                        <input id="password_input2" type="tel" name="phone_number"
                                            placeholder="Number">
                                    </div>
                                </div>
                                <div class="form_item_wrap">
                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    <h3 class="input_title">Password*</h3>
                                    <div class="form_item">
                                        <label for="password_input2"><i class="fas fa-lock"></i></label>
                                        <input id="password_input2" type="password" name="password"
                                            placeholder="Password">
                                    </div>
                                </div>
                                <div class="form_item_wrap">
                                    <h3 class="input_title">Confirm Password*</h3>
                                    <div class="form_item">
                                        <label for="password_input2"><i class="fas fa-lock"></i></label>
                                        <input id="password_input2" type="password" name="confirm_password"
                                            placeholder="Confirm Password">
                                    </div>
                                </div>
                                <div class="form_item_wrap">
                                    @error('g-recaptcha-response')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    <div class="form_item">
                                        {!! NoCaptcha::display() !!}

                                    </div>
                                </div>



                                <div class="form_item_wrap">
                                    <button type="submit" class="btn btn_secondary">Register</button>
                                </div>
                            </form>
                            @if (session('customer_reg_success'))
                                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                                    {{ session('customer_reg_success') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- register_section - end
                        ================================================== -->
@endsection
