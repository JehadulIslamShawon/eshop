@extends('layouts.dashboard')

@section('content')
    <div class="col-lg-12">
        <table class="table table-rounded">
            <thead>
                <tr>
                    <th scope="col">SL</th>
                    <th scope="col">Product Name</th>
                    <th scope="col">Category Name</th>
                    <th scope="col">Product Image</th>
                    <th scope="col">Action</th>
                    {{-- <th scope="col">Category Slug</th>
      <th scope="col">Category Photo</th>
      <th scope="col">Created At</th> --}}
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        {{-- <td>{{ $product->id }}</td> --}}
                        <td><strong>{{ $loop->iteration }}</strong></td>
                        <td>{{ $product->name }}</td>
                         <td><a href="#" class=" btn-sm">{{ $product->producttocategaroy->category_name }}</a></td>

                        <td> <img style="width: 70px"
                                src=" {{ asset('uploads/thumbnail_photo') }}/{{ $product->thumbnail }}" alt="">
                        </td>

                        <td><a href="{{ route('product.show', $product->id) }}" class="btn btn-primary btn-sm">Details</a></td>
                        <td><a href="{{ route('product.inventory', $product->id) }}" class="btn btn-success btn-sm">Inventory</a></td>
                        <td><a href="{{ route('product.edit', $product->id) }}" class="btn btn-info btn-sm">Edit</a></td>
                        <form action="{{ route('product.destroy', $product->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <td><button href="#" class="btn btn-danger btn-sm">Delete</button></td>
                        </form>
                    </tr>
                @empty
                    <td class="alert alert-info text-center">No product Found Yet</td>
                @endforelse
                {{-- @foreach ($categories as $category)
         <tr>
      <td>{{ $category->id }}</td>
      <td>{{ $category->category_name }}</td>
      <td>{{ $category->category_slag }}</td>
      <td>{{ $category->category_photo }}</td>
      <td>{{ $category->created_at }}</td>
    </tr>
    @endforeach --}}

            </tbody>
        </table>
    </div>
@endsection
