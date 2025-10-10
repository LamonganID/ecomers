@extends('customers.layouts.app')

@section('content')
<div class="container">
    <h1>Address Details</h1>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $item->label ?: 'Address' }}</h5>
            <p class="card-text">
                <strong>Recipient:</strong> {{ $item->recipient_name }}<br>
                <strong>Phone:</strong> {{ $item->phone }}<br>
                <strong>Address:</strong> {{ $item->address }}<br>
                <strong>City:</strong> {{ $item->city }}<br>
                <strong>State:</strong> {{ $item->state }}<br>
                <strong>Zip Code:</strong> {{ $item->zip_code }}<br>
                @if($item->is_default)
                    <span class="badge bg-primary">Default Address</span>
                @endif
            </p>
            <a href="{{ route('address.edit', $item->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('address.index') }}" class="btn btn-secondary">Back to Addresses</a>
        </div>
    </div>
</div>
@endsection
