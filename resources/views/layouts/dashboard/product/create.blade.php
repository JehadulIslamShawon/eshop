@extends('layouts.dashboard')

@section('content')
    <div class="row d-flex justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <h1>Add a new Product</h1>
                </div>
                <div class="card-body">
                    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Product Name</label>
                            <input type="text" class="form-control" placeholder="Product Name" name="name">
                        </div>
                        <div class="form-group">
                            <label>Product Category</label>
                            <select name="category_id" id="" class="form-control">
                                <option value="">Select Your Category</option>
                                {{-- $categories as $id => $category_name if i use  pluck function  --}}
                                @foreach ($categories as $category)
                                    <option value=" {{ $category->id }} ">{{ $category->category_name }}</option>
                                    {{-- <option value="{{ $category->id}}">{{ $category->category_name}}</option> --}}
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Purchase Price</label>
                            <input type="number" class="form-control" placeholder="Purchase Price" name="purchase_price">
                        </div>
                        <div class="form-group">
                            <label>Regular Price</label>
                            <input type="number" class="form-control" placeholder="Regular Price" name="regular_price">
                        </div>
                        <div class="form-group">
                            <label>Discount Price</label>
                            <input type="number" class="form-control" placeholder="Discount Price" name="discount_price">
                        </div>
                        <div class="form-group">
                            <label>Short Description</label>
                            <input type="text" class="form-control" placeholder="Short Description"
                                name="short_description">
                        </div>
                        <div class="form-group">
                            <label>Long Description</label>
                            <input type="text" class="form-control" placeholder="Long Description"
                                name="long_description">
                        </div>
                        <div class="form-group">
                            <label>Additional Information</label>
                            <input type="text" class="form-control" placeholder="Additional Information"
                                name="additional_information">
                        </div>
                        <div class="form-group">
                            <label>Product Thumbnail</label>
                            <input type="file" class="form-control" placeholder="Product Thumbnail" name="thumbnail"
                                onchange="document.getElementById('product_photo').src= window.URL.createObjectURL(this.files[0])">
                        </div>

                        <div class= "form-group">
                            <img src="" id="product_photo" alt="Preview"
                                style="width:180px; height:200px; display:none;">
                        </div>
                        <div class="form-group">
                            <label>Product Gallery</label>
                            <input multiple type="file" class="form-control" id="gal_images"
                                placeholder="Product Gallery" name="product_gal[]" accept="image/*">
                        </div>
                        {{-- script for preview photo  --}}
                        <script>
                            // image preview start
                            document.querySelector('input[name="thumbnail"]').addEventListener('change', function() {
                                const preview = document.getElementById('product_photo');
                                preview.style.display = 'block'; // make image visible
                            });
                            // image preview end
                            // for four image validation start
                            document.getElementById('gal_images').addEventListener('change', function() {
                                if (this.files.length > 4) {
                                    alert('You can only upload a maximum of 4 images.');
                                    this.value = ''; // Reset file input
                                }
                            });
                            // four image validation end
                        </script>
                        {{-- script for preview photo  --}}

                        <button type="submit" class="btn btn-primary">Add Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
