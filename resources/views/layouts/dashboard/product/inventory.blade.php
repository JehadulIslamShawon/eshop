@extends('layouts.dashboard')
@section('content')
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3>Inventory of {{ $products->name }} </h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th scope="col">SL</th>
                                <th scope="col">Size</th>
                                <th scope="col">Color</th>
                                <th scope="col">Color code</th>
                                <th scope="col">Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($inventory as $inventories)
                                <tr>
                                    <th scope="row"><strong>{{ $loop->iteration }}</strong></th>
                                    <td>{{ optional($inventories->rel_to_size)->size ?? 'N/A' }}</td>
                                    <td style="background-color:{{ optional($inventories->rel_to_color)->color_code ?? '#ffffff' }};">Shawon</td>

                                    <td>{{ optional($inventories->rel_to_color)->color_code }}</td>
                                    <td>{{ $inventories->quantity }} </td>

                                </tr>
                            @endforeach


                        </tbody>
                    </table>

                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4>Store inventory</h4>
                </div>
                <div class="card-body">
                    <div class="form">
                        <form action="{{ route('product.inventory.store', $products->id) }} " method="post">
                            @csrf
                            <div class="mb-3">
                                <label for="size">Name of Product</label>
                                <input type="text" class="form-control" disabled value="{{ $products->name }} ">
                            </div>
                            <div class="mb-3">
                                <label for="size">add a size</label>
                                <select name="size_id[]" id="" class="form-control">
                                    <option value="">Select Size</option>
                                    @foreach ($size as $sizes)
                                        <option value="{{ $sizes->id }}">{{ $sizes->size }} </option>
                                    @endforeach

                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="Color">Color</label>
                                <select name="color_id" class="form-control">
                                    <option value="">Select</option>
                                    @foreach ($color as $colors)
                                        <option value="{{ $colors->id }}">
                                            {{ $colors->color }} (↓)
                                        </option>

                                        <option disabled style="background-color:{{ $colors->color_code }}" value=""></option>

                                    @endforeach
                                </select>

                            </div>

                            <div class="mb-3">
                                <label for="quantity">Quantity</label>
                                <input type="number" class="form-control" name="quantity" id="">
                            </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary">submit</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
