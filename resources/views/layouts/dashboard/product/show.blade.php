
@extends('layouts.dashboard')

@section('content')
    <div class="row">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Product Details</div>
                </div>
                <div class="card-body">
                    <table class="table table-rounded">
                        <tr>
                            <td>SL</td>
                            <td>{{ $product->id }}</td>
                        </tr>
                        <tr>
                            <td scope="col">Product Name</td>
                            <td>{{ $product->name }}</td>
                        </tr>
                        <tr>
                            <td scope="col">Product category Name</td>
                            <td>
                                @foreach ($categories as $catefry)
                                    {{-- {{ $catefry->id }} --}}

                                    @if ($catefry->id == $product->category_id)
                                        {{ $catefry->category_name }}
                                    @endif
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <td scope="col">Product category id</td>
                            <td>{{ $product->category_id }}</td>
                        </tr>
                        <tr>
                            <td scope="col">Product purchase_price</td>
                            <td>{{ $product->purchase_price }}</td>
                        </tr>
                        <tr>
                            <td scope="col">Product regular_price</td>
                            <td>{{ $product->regular_price }}</td>
                        </tr>
                        <tr>
                            <td scope="col">Product discount_price</td>
                            <td>{{ $product->discount_price }}</td>
                        </tr>
                        <tr>
                            <td scope="col">Product short_description</td>
                            <td>{{ $product->short_description }}</td>
                        </tr>
                        <tr>
                            <td scope="col">Product long_description</td>
                            <td>{{ $product->long_description }}</td>
                        </tr>
                        <tr>
                            <td scope="col">Product additional_information</td>
                            <td>{{ $product->additional_information }}</td>
                        </tr>
                        <tr>
                            <td scope="col">Product Photo</td>
                            <td> <img style="width: 70px"
                                    src=" {{ asset('uploads/thumbnail_photo') }}/{{ $product->thumbnail }}"
                                    alt=""> </td>
                        </tr>
                        <tr>
                            <td scope="col">Product Upload Time</td>
                            <td>{{ $product->created_at }}</td>
                        </tr>
                        <tr>
                            <td scope="col">Product update Time</td>
                            <td>{{ $product->updated_at }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
