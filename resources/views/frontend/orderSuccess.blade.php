
@extends('layouts.frontendmaster')
@section('content')
         <!-- breadcrumb_section - start
            ================================================== -->
            <div class="breadcrumb_section">
                <div class="container">
                    <ul class="breadcrumb_nav ul_li">
                        <li><a href="{{ route('index') }}">Home</a></li>
                        <li>Order Success</li>
                    </ul>
                </div>
            </div>
            <!-- breadcrumb_section - end
            ================================================== -->

            <!-- start order success-section -->
            <section>
                <div class="container">
                    <div class="card my-3">
                        <div class="card-header">
                            <h2>Congratulations</h2>
                        </div>
                        <div class="card-body">
                            <div class="success-message">
                            <h3>wow! Your Order got success!</h3>
                            <p>Thank you confirmed the order</p>
                            <a href="{{ route('index') }}" class="btn btn_primary">Back to home</a>
                        </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- end order success-section -->
@endsection
