@extends('layouts/header_footer/header')



{{-- Content body start
        ***********************************--> --}}
<div class="content-body">
    <div class="container-fluid">
        <div class="page-titles">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">App</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">Profile</a></li>
            </ol>
        </div>
        <!-- row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="profile card card-body px-3 pt-3 pb-0">
                    <div class="profile-head">
                        <div class="photo-content">
                            <div class="cover-photo"
                                style="background-image: url('{{ Auth::check() && Auth::user()->cover_photo
                                    ? asset('uploads/cover_photo/' . Auth::user()->cover_photo)
                                    : asset('dashboard_assets/images/profile/default_cover_photo.jpeg') }}');">
                                <div class="">
                                    {{-- @if (Auth::check() && Auth::user()->cover_photo)
                                <img src="{{ asset('uploads/cover_photo') }}/{{ Auth::user()->cover_photo }}"
                                    class="img-fluid"  alt="">
                            @else
                                <img src="{{ asset('dashboard_assets') }}/images/profile/default_cover_photo.jpeg"
                                    class="img-fluid"  alt="">
                            @endif --}}
                                </div>
                            </div>
                        </div>
                        <div class="profile-info">
                            <div class="profile-photo">

                                @if (Auth::user()->profile_photo)
                                    <img src="{{ asset('uploads/profile_photo') }}/{{ Auth::user()->profile_photo }}"
                                        class="img-fluid rounded-circle" alt="">
                                @else
                                    <img src="{{ asset('dashboard_assets') }}/images/profile/default_profile_photo.png"
                                        class="img-fluid rounded-circle" alt="">
                                @endif
                            </div>
                            <div class="profile-details">
                                <div class="profile-name px-3 pt-2">
                                    <h4 class="text-primary mb-0">{{ Auth::user()->name }}</h4>
                                    <p>Web Developer</p>
                                </div>
                                <div class="profile-email px-2 pt-2">
                                    <h4 class="text-muted mb-0">{{ Auth::user()->email }}</h4>
                                    <p>Email</p>
                                </div>
                                <div class="dropdown ml-auto">
                                    <a href="#" class="btn btn-primary light sharp" data-toggle="dropdown"
                                        aria-expanded="true"><svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"></rect>
                                                <circle fill="#000000" cx="5" cy="12" r="2"></circle>
                                                <circle fill="#000000" cx="12" cy="12" r="2"></circle>
                                                <circle fill="#000000" cx="19" cy="12" r="2"></circle>
                                            </g>
                                        </svg></a>
                                    <ul class="dropdown-menu dropdown-menu-right">
                                        <li class="dropdown-item"><i class="fa fa-user-circle text-primary mr-2"></i>
                                            View profile</li>
                                        <li class="dropdown-item"><i class="fa fa-users text-primary mr-2"></i> Add to
                                            close friends</li>
                                        <li class="dropdown-item"><i class="fa fa-plus text-primary mr-2"></i> Add to
                                            group</li>
                                        <li class="dropdown-item"><i class="fa fa-ban text-primary mr-2"></i> Block</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-5 col-lg-5">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Profile Photo Change</h4>
                    </div>
                    <div class="card-body">
                        <div class="">
                            @if (Auth::check() && Auth::user()->profile_photo)
                                <img src="{{ asset('uploads/profile_photo') }}/{{ Auth::user()->profile_photo }}"
                                    class="img-fluid rounded-circle" width="200" height="200" alt="">
                            @else
                                <img src="{{ asset('dashboard_assets') }}/images/profile/default_profile_photo.png"
                                    class="img-fluid rounded-circle" width="200" height="200" alt="">
                            @endif
                        </div>
                        <div class="basic-form">
                            <form action="{{ url('profile/photo/upload') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <input class="form-control form-control-lg" type="file" name="profile_photo">
                                </div>
                                <button class="btn btn-success">Photo Upload</button>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-7 col-lg-7">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">cover Photo Change</h4>
                    </div>
                    <div class="card-body">
                        <div class="">
                            @if (Auth::check() && Auth::user()->cover_photo)
                                <img src="{{ asset('uploads/cover_photo') }}/{{ Auth::user()->cover_photo }}"
                                    class="img-fluid" width="500" height="200" alt="">
                            @else
                                <img src="{{ asset('dashboard_assets') }}/images/profile/default_cover_photo.jpeg"
                                    class="img-fluid" width="500" height="200" alt="">
                            @endif
                        </div>
                        <div class="basic-form">
                            <form action="{{ url('cover/photo/upload') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <input class="form-control form-control-lg" type="file" name="cover_photo">
                                </div>
                                <button class="btn btn-success">cover Photo Upload</button>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Password Change</h4>
                    </div>
                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ url('password/change') }}" method="POST">
                                @csrf
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Old Password</label>
                                    <div class="col-sm-9">
                                        <input type="password"
                                            class="form-control @error('old_password') is-invalid @enderror"
                                            placeholder="Old Password" name="old_password" required
                                            autocomplete="current-password">
                                        @error('old_password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror

                                    </div>

                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">New Password</label>
                                    <div class="col-sm-9">
                                        <input type="password"
                                            class="form-control @error('new_password') is-invalid @enderror"
                                            placeholder="New Password" name="new_password" required
                                            autocomplete="current-password">
                                        @error('new_password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror

                                    </div>

                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Confirm Password</label>
                                    <div class="col-sm-9">
                                        <input type="password"
                                            class="form-control @error('confirm_password') is-invalid @enderror"
                                            placeholder="Confirm Password" name="confirm_password" required
                                            autocomplete="current-password">
                                        @error('confirm_password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror

                                    </div>

                                </div>


                                <div class="form-group row">
                                    <div class="col-sm-10">
                                        <button type="submit" class="btn btn-primary">Change Password</button>
                                    </div>
                                </div>
                                @if (session('failed'))
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        {{ session('failed') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                                {{-- <div class="btn btn-success"> --}}
                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                                {{-- </div> --}}
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Phone Varify</h4>
                    </div>
                    <div class="card-body">
                        <div class="basic-form">

                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Old Phone Number</label>
                                <div class="col-sm-9">
                                    {{-- <input type="text" class="form-control" value="{{ Auth::user()->phone_number }}" readonly>  --}}
                                    <h4 class="pt-3">{{ auth()->user()->phone_number }}</h4>
                                </div>
                                @if ($verification_status)
                                    <span><a class="btn btn-success btn-sm ml-3" href="#"
                                            type="button">varified</a> </span>
                                @else
                                    <span><a class="btn btn-danger btn-sm ml-3" href="#"
                                            type="button">Unvarify</a> </span>
                                    <span><a class="btn btn-success btn-sm ml-3"
                                            href=" {{ url('phone/number/verify') }}" type="button">Varify
                                            Now</a> </span>
                                @endif


                                @if (session('opt_success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ session('opt_success') }}
                                    </div>
                                @endif

                            </div>
                            @if (!$verification_status)
                                <form action="{{ url('code/confirm') }}" method="POST">
                                    @csrf
                                    <div class="div">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label">OTP Code</label>
                                            <div class="col-sm-9">
                                                <input type="text"class="form-control" placeholder="OTP"
                                                    name="code" required autocomplete>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-sm-10">
                                                <button type="submit" class="btn btn-primary">OTP Confirm</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            @endif

                            @if (session('opt_match'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('opt_match') }}
                                </div>
                            @endif
                            @if (session('opt_doesnot_match'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('opt_doesnot_match') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">

            <div class="col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <div class="profile-statistics mb-5">
                            <div class="text-center">
                                <div class="row">
                                    <div class="col">
                                        <h3 class="m-b-0">150</h3><span>Follower</span>
                                    </div>
                                    <div class="col">
                                        <h3 class="m-b-0">140</h3><span>Place Stay</span>
                                    </div>
                                    <div class="col">
                                        <h3 class="m-b-0">45</h3><span>Reviews</span>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <a href="javascript:void()" class="btn btn-primary mb-1 mr-1">Follow</a>
                                    <a href="javascript:void()" class="btn btn-primary mb-1" data-toggle="modal"
                                        data-target="#sendMessageModal">Send Message</a>
                                </div>
                            </div>
                            <!-- Modal -->
                            <div class="modal fade" id="sendMessageModal">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Send Message</h5>
                                            <button type="button" class="close"
                                                data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <form class="comment-form">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label class="text-black font-w600">Name <span
                                                                    class="required">*</span></label>
                                                            <input type="text" class="form-control" value="Author"
                                                                name="Author" placeholder="Author">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label class="text-black font-w600">Email <span
                                                                    class="required">*</span></label>
                                                            <input type="text" class="form-control" value="Email"
                                                                placeholder="Email" name="Email">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label class="text-black font-w600">Comment</label>
                                                            <textarea rows="8" class="form-control" name="comment" placeholder="Comment"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="form-group mb-0">
                                                            <input type="submit" value="Post Comment"
                                                                class="submit btn btn-primary" name="submit">
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body">
                        <div class="profile-tab">
                            <div class="custom-tab-1">
                                <ul class="nav nav-tabs">
                                    <li class="nav-item"><a href="#my-posts" data-toggle="tab"
                                            class="nav-link active show">Posts</a>
                                    </li>
                                    <li class="nav-item"><a href="#about-me" data-toggle="tab"
                                            class="nav-link">About Me</a>
                                    </li>
                                    <li class="nav-item"><a href="#profile-settings" data-toggle="tab"
                                            class="nav-link">Setting</a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div id="my-posts" class="tab-pane fade active show">
                                        <div class="my-post-content pt-3">
                                            <div class="post-input">
                                                <textarea name="textarea" id="textarea" cols="30" rows="5" class="form-control bg-transparent"
                                                    placeholder="Please type what you want...."></textarea>
                                                <a href="javascript:void()" class="btn btn-primary light px-3"><i
                                                        class="fa fa-link"></i> </a>
                                                <a href="javascript:void()" class="btn btn-primary light mr-1 px-3"><i
                                                        class="fa fa-camera"></i> </a><a href="javascript:void()"
                                                    class="btn btn-primary">Post</a>
                                            </div>
                                            <div class="profile-uoloaded-post border-bottom-1 pb-5">
                                                <img src="images/profile/8.jpg" alt="" class="img-fluid">
                                                <a class="post-title" href="post-details.html">
                                                    <h3 class="text-black">Collection of textile samples lay spread
                                                    </h3>
                                                </a>
                                                <p>A wonderful serenity has take possession of my entire soul like these
                                                    sweet morning of spare which enjoy whole heart.A wonderful serenity
                                                    has take possession of my entire soul like these sweet morning
                                                    of spare which enjoy whole heart.</p>
                                                <button class="btn btn-primary mr-2"><span class="mr-2"><i
                                                            class="fa fa-heart"></i></span>Like</button>
                                                <button class="btn btn-secondary" data-toggle="modal"
                                                    data-target="#replyModal"><span class="mr-2"><i
                                                            class="fa fa-reply"></i></span>Reply</button>
                                            </div>
                                            <div class="profile-uoloaded-post border-bottom-1 pb-5">
                                                <img src="images/profile/9.jpg" alt="" class="img-fluid">
                                                <a class="post-title" href="post-details.html">
                                                    <h3 class="text-black">Collection of textile samples lay spread
                                                    </h3>
                                                </a>
                                                <p>A wonderful serenity has take possession of my entire soul like these
                                                    sweet morning of spare which enjoy whole heart.A wonderful serenity
                                                    has take possession of my entire soul like these sweet morning
                                                    of spare which enjoy whole heart.</p>
                                                <button class="btn btn-primary mr-2"><span class="mr-2"><i
                                                            class="fa fa-heart"></i></span>Like</button>
                                                <button class="btn btn-secondary" data-toggle="modal"
                                                    data-target="#replyModal"><span class="mr-2"><i
                                                            class="fa fa-reply"></i></span>Reply</button>
                                            </div>
                                            <div class="profile-uoloaded-post pb-3">
                                                <img src="images/profile/8.jpg" alt="" class="img-fluid">
                                                <a class="post-title" href="post-details.html">
                                                    <h3 class="text-black">Collection of textile samples lay spread
                                                    </h3>
                                                </a>
                                                <p>A wonderful serenity has take possession of my entire soul like these
                                                    sweet morning of spare which enjoy whole heart.A wonderful serenity
                                                    has take possession of my entire soul like these sweet morning
                                                    of spare which enjoy whole heart.</p>
                                                <button class="btn btn-primary mr-2"><span class="mr-2"><i
                                                            class="fa fa-heart"></i></span>Like</button>
                                                <button class="btn btn-secondary" data-toggle="modal"
                                                    data-target="#replyModal"><span class="mr-2"><i
                                                            class="fa fa-reply"></i></span>Reply</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="about-me" class="tab-pane fade">
                                        <div class="profile-about-me">
                                            <div class="pt-4 border-bottom-1 pb-3">
                                                <h4 class="text-primary">About Me</h4>
                                                <p class="mb-2">A wonderful serenity has taken possession of my
                                                    entire soul, like these sweet mornings of spring which I enjoy with
                                                    my whole heart. I am alone, and feel the charm of existence was
                                                    created for the bliss of souls like mine.I am so happy, my dear
                                                    friend, so absorbed in the exquisite sense of mere tranquil
                                                    existence, that I neglect my talents.</p>
                                                <p>A collection of textile samples lay spread out on the table - Samsa
                                                    was a travelling salesman - and above it there hung a picture that
                                                    he had recently cut out of an illustrated magazine and housed in a
                                                    nice, gilded frame.</p>
                                            </div>
                                        </div>
                                        <div class="profile-skills mb-5">
                                            <h4 class="text-primary mb-2">Skills</h4>
                                            <a href="javascript:void()"
                                                class="btn btn-primary light btn-xs mb-1">Admin</a>
                                            <a href="javascript:void()"
                                                class="btn btn-primary light btn-xs mb-1">Dashboard</a>
                                            <a href="javascript:void()"
                                                class="btn btn-primary light btn-xs mb-1">Photoshop</a>
                                            <a href="javascript:void()"
                                                class="btn btn-primary light btn-xs mb-1">Bootstrap</a>
                                            <a href="javascript:void()"
                                                class="btn btn-primary light btn-xs mb-1">Responsive</a>
                                            <a href="javascript:void()"
                                                class="btn btn-primary light btn-xs mb-1">Crypto</a>
                                        </div>
                                        <div class="profile-lang  mb-5">
                                            <h4 class="text-primary mb-2">Language</h4>
                                            <a href="javascript:void()" class="text-muted pr-3 f-s-16"><i
                                                    class="flag-icon flag-icon-us"></i> English</a>
                                            <a href="javascript:void()" class="text-muted pr-3 f-s-16"><i
                                                    class="flag-icon flag-icon-fr"></i> French</a>
                                            <a href="javascript:void()" class="text-muted pr-3 f-s-16"><i
                                                    class="flag-icon flag-icon-bd"></i> Bangla</a>
                                        </div>
                                        <div class="profile-personal-info">
                                            <h4 class="text-primary mb-4">Personal Information</h4>
                                            <div class="row mb-2">
                                                <div class="col-sm-3 col-5">
                                                    <h5 class="f-w-500">Name <span class="pull-right">:</span>
                                                    </h5>
                                                </div>
                                                <div class="col-sm-9 col-7"><span>Mitchell C.Shay</span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-sm-3 col-5">
                                                    <h5 class="f-w-500">Email <span class="pull-right">:</span>
                                                    </h5>
                                                </div>
                                                <div class="col-sm-9 col-7"><span>example@examplel.com</span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-sm-3 col-5">
                                                    <h5 class="f-w-500">Availability <span class="pull-right">:</span>
                                                    </h5>
                                                </div>
                                                <div class="col-sm-9 col-7"><span>Full Time (Free Lancer)</span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-sm-3 col-5">
                                                    <h5 class="f-w-500">Age <span class="pull-right">:</span>
                                                    </h5>
                                                </div>
                                                <div class="col-sm-9 col-7"><span>27</span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-sm-3 col-5">
                                                    <h5 class="f-w-500">Location <span class="pull-right">:</span>
                                                    </h5>
                                                </div>
                                                <div class="col-sm-9 col-7"><span>Rosemont Avenue Melbourne,
                                                        Florida</span>
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-sm-3 col-5">
                                                    <h5 class="f-w-500">Year Experience <span
                                                            class="pull-right">:</span></h5>
                                                </div>
                                                <div class="col-sm-9 col-7"><span>07 Year Experiences</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="profile-settings" class="tab-pane fade">
                                        <div class="pt-3">
                                            <div class="settings-form">
                                                <h4 class="text-primary">Account Setting</h4>
                                                <form>
                                                    <div class="form-row">
                                                        <div class="form-group col-md-6">
                                                            <label>Email</label>
                                                            <input type="email" placeholder="Email"
                                                                class="form-control">
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>Password</label>
                                                            <input type="password" placeholder="Password"
                                                                class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Address</label>
                                                        <input type="text" placeholder="1234 Main St"
                                                            class="form-control">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Address 2</label>
                                                        <input type="text"
                                                            placeholder="Apartment, studio, or floor"
                                                            class="form-control">
                                                    </div>
                                                    <div class="form-row">
                                                        <div class="form-group col-md-6">
                                                            <label>City</label>
                                                            <input type="text" class="form-control">
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label>State</label>
                                                            <select class="form-control default-select"
                                                                id="inputState">
                                                                <option selected="">Choose...</option>
                                                                <option>Option 1</option>
                                                                <option>Option 2</option>
                                                                <option>Option 3</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-2">
                                                            <label>Zip</label>
                                                            <input type="text" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input"
                                                                id="gridCheck">
                                                            <label class="custom-control-label" for="gridCheck"> Check
                                                                me out</label>
                                                        </div>
                                                    </div>
                                                    <button class="btn btn-primary" type="submit">Sign
                                                        in</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Modal -->
                            <div class="modal fade" id="replyModal">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Post Reply</h5>
                                            <button type="button" class="close"
                                                data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <form>
                                                <textarea class="form-control" rows="4">Message</textarea>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-danger light"
                                                data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary">Reply</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--**********************************
           Content body end
        ***********************************-->



@extends('layouts/header_footer/footer')
