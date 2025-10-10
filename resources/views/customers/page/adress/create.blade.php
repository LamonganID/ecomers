@extends('customers.layouts.app')

@section('content')
<div class="container">
    <h1>Add New Address</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('address.store') }}" method="POST">
        @csrf

        <div class="form-group mb-3">
            <label for="label">Label (optional)</label>
            <input type="text" name="label" id="label" class="form-control" value="{{ old('label') }}">
        </div>

        <div class="form-group mb-3">
            <label for="recipient_name">Recipient Name</label>
            <input type="text" name="recipient_name" id="recipient_name" class="form-control" value="{{ old('recipient_name') }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="phone">Phone</label>
            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="address">Address</label>
            <textarea name="address" id="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
        </div>

        <div class="form-group mb-3">
            <label for="city">City</label>
            <input type="text" name="city" id="city" class="form-control" value="{{ old('city') }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="state">State</label>
            <input type="text" name="state" id="state" class="form-control" value="{{ old('state') }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="zip_code">Zip Code</label>
            <input type="text" name="zip_code" id="zip_code" class="form-control" value="{{ old('zip_code') }}" required>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_default" id="is_default" class="form-check-input" value="1" {{ old('is_default') ? 'checked' : '' }}>
            <label for="is_default" class="form-check-label">Set as default address</label>
        </div>

        <button type="submit" class="btn btn-primary">Save Address</button>
        <a href="{{ route('address.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
