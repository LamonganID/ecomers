@extends('customers.layouts.app')

@section('content')
<div class="container">
    <h1>My Addresses</h1>
    <a href="{{ route('address.create') }}" class="btn btn-primary mb-3">Add New Address</a>

    @if($items->count() > 0)
        <div class="row">
            @foreach($items as $address)
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $address->label ?: 'Address' }}</h5>
                            <p class="card-text">
                                {{ $address->recipient_name }}<br>
                                {{ $address->address }}<br>
                                {{ $address->city }}, {{ $address->state }} {{ $address->zip_code }}<br>
                                Phone: {{ $address->phone }}
                            </p>
                            @if($address->is_default)
                                <span class="badge bg-primary">Default</span>
                            @endif
                            <a href="{{ route('address.show', $address->id) }}" class="btn btn-info btn-sm">View</a>
                            <a href="{{ route('address.edit', $address->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('address.destroy', $address->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>No addresses found. <a href="{{ route('address.create') }}">Add one now</a></p>
    @endif
</div>
@endsection
