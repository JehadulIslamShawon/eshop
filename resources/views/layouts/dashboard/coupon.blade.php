

@extends('layouts/dashboard')
@section('content')
   <div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">add coupon</div>
            <div class="card-body">
                <form action="{{ route('addcoupon') }}" method="POST" >
            @csrf
            <div class="form-group">
                <label>coupon name Name</label>
                <input type="text" class="form-control" placeholder="Coupon Name" name="coupon_name">
            </div>
            <div class="form-group">
                <label>coupon Type</label>
                <select name="type" id="" class="form-control">
                    <option value="1">Solid</option>
                    <option value="2">Percentage</option>
                </select>
            </div>
            <div class="form-group">
                <label>coupon Discount</label>
                <input type="number" class="form-control" placeholder="Coupon Discount" name="coupon_discount">
            </div>

             <div class="form-group">
                <label>coupon Validity</label>
                <input type="date" class="form-control"  name="coupon_date">
            </div>
            <button type="submit" class="btn btn-primary">Add Coupon</button>
        </form>
            </div>
        </div>
    </div>
    <div class="col-lg-10">

      <div class="card">
        <div class="card-header">Coupon list</div>
        <div class="card-body">
              <table class="table table-rounded">
            <thead>
                <tr>
                    <th scope="col">SL</th>
                    <th scope="col">Coupon Name</th>
                    <th scope="col">type</th>
                    <th scope="col">discount</th>
                    <th scope="col">Validity</th>
                    <th scope="col">created</th>
                    <th scope="col" colspan="2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($couponn as $coupon)
                    <tr>
                        <td><strong>{{ $loop->iteration }}</strong></td>
                        <td>{{ $coupon->coupon_name }}</td>
                        <td>{{ $coupon->type==1 ?'Solid':'Percentage' }}</td>
                        <td>{{ $coupon->coupon_discount }}</td>
                        <td>{{ $coupon->coupon_date }}</td>
                        <td>{{ $coupon->created_at }}</td>
                        <td><a href="#" class="btn btn-info btn-sm">Edit</a></td>
                        <td><a href="{{ route('coupondelete',$coupon->id) }}" class="btn btn-danger btn-sm">Delete</a></td>
                    </tr>
                @empty
                    <td class="alert alert-info text-center">No Coupon Found Yet</td>
                @endforelse
            </tbody>
        </table>
        </div>
      </div>

    </div>
   </div>
@endsection
