@extends('layouts.dashboard')

@section('content')
    <div class="div">
        {{ __('ID:') }} {{ Auth::user()->id }}</br>
        {{ __('Username:') }} {{ Auth::user()->name }}</br>
        {{ __('Role:') }} {{ Auth::user()->role }}</br>
        <h2>Your email is: {{ Auth::user()->email }}</h2></br>
    </div>
@endsection





