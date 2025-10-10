@extends('customers.layouts.app')

@section('content')
<div class="container">
    <h1>Edit Address</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('address.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label for="label">Label (optional)</label>
            <input type="text" name="label" id="label" class="form-control" value="{{ old('label', $item->label) }}">
        </div>

        <div class="form-group mb-3">
            <label for="recipient_name">Recipient Name</label>
            <input type="text" name="recipient_name" id="recipient_name" class="form-control" value="{{ old('recipient_name', $item->recipient_name) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="phone">Phone</label>
            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $item->phone) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="address">Address</label>
            <textarea name="address" id="address" class="form-control" rows="3" required>{{ old('address', $item->address) }}</textarea>
        </div>

        <div class="form-group mb-3">
            <label for="city">City</label>
            <input type="text" name="city" id="city" class="form-control" value="{{ old('city', $item->city) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="state">State</label>
            <input type="text" name="state" id="state" class="form-control" value="{{ old('state', $item->state) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="zip_code">Zip Code</label>
            <input type="text" name="zip_code" id="zip_code" class="form-control" value="{{ old('zip_code', $item->zip_code) }}" required>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_default" id="is_default" class="form-check-input" value="1" {{ old('is_default', $item->is_default) ? 'checked' : '' }}>
            <label for="is_default" class="form-check-label">Set as default address</label>
        </div>

        <button type="submit" class="btn btn-primary">Update Address</button>
        <a href="{{ route('address.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
