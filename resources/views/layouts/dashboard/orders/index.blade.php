@extends('layouts.dashboard')
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h2>Order List</h2>
                </div>
                <div class="card-body">
                    <div class="table">
                        <table class="table table-bordered">
                            <tr>
                                <th>Order Id</th>
                                <th>Name</th>
                                <th>Total</th>
                                <th>Order Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                            @foreach ($order as $orders)
                                <tr>
                                    <td>{{ $orders->order_id }}</td>
                                    <td>{{ $orders->name }}</td>
                                    <td>{{ $orders->total }}</td>
                                    <td>{{ $orders->created_at->diffForHumans() }}</td>
                                    <td>
                                        @if ($orders->status == 0)
                                            Placed
                                        @elseif ($orders->status == 1)
                                            Processing
                                        @elseif ($orders->status == 2)
                                            Shipped
                                        @elseif ($orders->status == 3)
                                            Delivered
                                        @elseif ($orders->status == 4)
                                            Cancel
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('order.status', $orders->id) }}" method="post">
                                            @csrf
                                            <div class="dropdown">
                                                <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Actions
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <button name="status" value="0" class="dropdown-item"
                                                        type="submit" href="#">Placed</button>
                                                    <button name="status" value="1" class="dropdown-item"
                                                        type="submit">Processing</button>
                                                    <button name="status" value="2" class="dropdown-item"
                                                        type="submit">Shipped</button>
                                                    <button name="status" value="3" class="dropdown-item"
                                                        type="submit">Delivered</button>
                                                    <button name="status" value="4" class="dropdown-item"
                                                        type="submit">Cancel</button>
                                                </div>
                                            </div>
                                        </form>

                                    </td>


                                </tr>
                            @endforeach


                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
