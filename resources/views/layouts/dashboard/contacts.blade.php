
@extends('layouts/dashboard')
@section('content')
    <div class="row">
        <div class="col-lg-12">
             <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Contact Message List</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-responsive-md">
                            <thead>
                                <tr>
                                    <th class="width80">SL</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                 @foreach ($contacts as $customer_contacts)
                                    <tr>
                                        <td><strong>{{ $loop->iteration }}</strong></td>
                                        <td>{{ $customer_contacts['name'] }}</td>
                                        <td>{{ $customer_contacts['email'] }}</td>
                                        <td>{{ $customer_contacts['subject'] }}</td>
                                        <td>{{ $customer_contacts['message'] }}</td>
                                        <td><span class="badge light badge-success">{{ $customer_contacts['created_at'] }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- @php
        print_r($customer_contacts->id);
        print_r($customer_contacts->name);
        print_r($customer_contacts->email);
        print_r($customer_contacts->subject);
        print_r($customer_contacts->message);
    @endphp --}}
     {{-- @foreach ($contacts as $customer_contacts)
    {{ $customer_contacts }}
    {{ $customer_contacts['id'] }}
    {{ $customer_contacts['name'] }}
    {{ $customer_contacts['email'] }}
    {{ $customer_contacts['subject'] }}
    {{ $customer_contacts['message'] }}
    {{ $customer_contacts['created_at'] }}
@endforeach --}}
@endsection
