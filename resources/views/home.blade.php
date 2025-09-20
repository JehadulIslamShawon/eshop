@extends('layouts.dashboard')

@section('content')
    <div class="row">
        <div class="col-xl-6 col-xxl-12">
            <div class="row">
                <div class="col-sm-6">
                    <div class="card avtivity-card">
                        <div class="card-body">
                            <h2>Welcome</h2>
                            <div class="div">
                                {{ __('ID:') }} {{ Auth::user()->id }}</br>
                                {{ __('Username:') }} {{ Auth::user()->name }}</br>
                                {{ __('Role:') }} {{ Auth::user()->role }}</br>
                                <h2>Your email is: {{ Auth::user()->email }}</h2></br>
                            </div>
                            {{-- @yield('content') --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
