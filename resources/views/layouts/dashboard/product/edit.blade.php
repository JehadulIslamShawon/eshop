@extends('layouts.dashboard')

@section('content')
    <div class="row d-flex justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <h1>Edit a Product</h1>
                </div>
                <div class="card-body">
                    <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="form-group">
                            <label>Product Name</label>
                            <input type="text" class="form-control" placeholder="Product Name" name="name"
                                value="{{ $product->name }}">
                        </div>
                        <div class="form-group">
                            <label>Product Category</label>
                            <select name="category_id" id="" class="form-control">

                                {{-- <option value="">
                                     @foreach ($categories as $catefry)
                                    @if ($catefry->id == $product->category_id)
                                        {{ $catefry->category_name }}
                                    @endif
                                @endforeach --}}

                                </option>
                                {{-- $categories as $id => $category_name if i use  pluck function  --}}
                                @foreach ($categories as $category)
                                    <option value=" {{ $category->id }} "
                                        @if ($category->id == $product->category_id) {{ 'selected' }} @endif>
                                        {{ $category->category_name }}</option>
                                    {{-- <option value="{{ $category->id}}">{{ $category->category_name}}</option> --}}
                                @endforeach
                                {{-- <option value=""  selected>choose</option> --}}
                            </select>

                        </div>
                        <div class="form-group">
                            <label>Purchase Price</label>
                            <input type="number" class="form-control" placeholder="Purchase Price" name="purchase_price"
                                value="{{ $product->purchase_price }}">
                        </div>
                        <div class="form-group">
                            <label>Regular Price</label>
                            <input type="number" class="form-control" placeholder="Regular Price" name="regular_price"
                                value="{{ $product->regular_price }}">
                        </div>
                        <div class="form-group">
                            <label>Discount Price</label>
                            <input type="number" class="form-control" placeholder="Discount Price" name="discount_price"
                                value="{{ $product->discount_price }}">
                        </div>
                        <div class="form-group">
                            <label>Short Description</label>
                            <input type="text" class="form-control" placeholder="Short Description"
                                name="short_description" value="{{ $product->short_description }}">
                        </div>
                        <div class="form-group">
                            <label>Long Description</label>
                            <input type="text" class="form-control" placeholder="Long Description"
                                name="long_description" value="{{ $product->long_description }}">
                        </div>
                        <div class="form-group">
                            <label>Additional Information</label>
                            <input type="text" class="form-control" placeholder="Additional Information"
                                name="additional_information" value="{{ $product->additional_information }}">
                        </div>
                        {{-- <div class="form-group">
                            <label>Size</label>
                            <select class="form-control" name="sizes[]" multiple aria-label="Default select example">
                                @foreach ($sizes as $size)
                                    <option value="{{ $size->size }}">{{ $size->size }}</option>
                                @endforeach

                            </select>
                        </div> --}}
                        <div class="form-group">
                            <label>Available  Size :</label>
                                {{-- @foreach ($product as $products)
                                    {{ explode(",",$product->sizes) }}
                                @endforeach --}}

                            {{ $product->sizes }}
                        </div>
                        <div class="form-group">
                            <label>Old Thumbnail Photo</label>
                            <img style="width: 70px"
                                src=" {{ asset('uploads/thumbnail_photo') }}/{{ $product->thumbnail }}" alt="">
                        </div>
                        <div class="form-group">
                            <label>Product Thumbnail Photo</label>
                            <input type="file" class="form-control" placeholder="Product Thumbnail" name="thumbnail">
                        </div>

                        <button type="submit" class="btn btn-primary">Edit Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection



