@extends('layouts/header_footer/header')


<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-6 col-xxl-12">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="card avtivity-card">
                            <div class="card-body">
                               <h2>Welcome</h2>
                               @yield('content')
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>






@extends('layouts/header_footer/footer')
