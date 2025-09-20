@extends('layouts.dashboard')

@section('content')
    <div class="row">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Category Details</div>
                </div>
                <div class="card-body">
                    <table class="table table-rounded">
                        <tr>
                            <td>SL</td>
                            <td>{{ $category->id }}</td>
                        </tr>
                        <tr>
                            <td scope="col">Category Name</td>
                            <td>{{ $category->category_name }}</td>
                        </tr>
                        <tr>
                            <td scope="col">Ctegory Slug</td>
                            <td>{{ $category->category_slag }}</td>
                        </tr>
                        <tr>
                            <td scope="col">Category Photo</td>
                            <td> <img style="width: 70px"
                                    src=" {{ asset('uploads/category_photo') }}/{{ $category->category_photo }}"
                                    alt=""> </td>
                        </tr>
                        <tr>
                            <td scope="col">Category Time</td>
                            <td>{{ $category->created_at }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-10">
            <div class="card p-4 mb-4" style="min-height: 200px; font-size: 1.2rem;">
                <h5 class="card-title mb-4" style="font-weight: 700;">Category Details</h5>
                <div class=" align-items-center justify-content-between flex-wrap">

                    <div class="me-4 mb-4">
                        <strong>Category Name:</strong> {{ $category->category_name }}

                    </div>

                    <div class="me-4 mb-4">
                        <strong>Category Slug:</strong> {{ $category->category_slag }}
                    </div>

                    <div class="me-4 mb-3 d-flex align-items-center">
                        <strong class="me-2">Category Photo:</strong>
                        <img style="height: 60px; width: auto; object-fit: cover; border-radius: 5px;"
                            src="{{ asset('uploads/category_photo') }}/{{ $category->category_photo }}" alt="Category Photo"
                            style="height: 70px; width:auto; object-fit: cover;">
                    </div>

                    <div>
                        <strong>Category Time:</strong> {{ $category->created_at }}
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
