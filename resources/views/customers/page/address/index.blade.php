@extends('customers.layouts.app')
@section('title','My Addresses')
@section('content')
@auth
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold">My Addresses</h1>
                <a href="{{ route('address.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Add Address</a>
            </div>

            @if($items->count() > 0)
                <div class="space-y-4">
                    @foreach($items as $address)
                    <div class="bg-gray-800 rounded-lg p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-medium">{{ $address->label }}</h3>
                                <p class="text-gray-300">{{ $address->recipient_name }}</p>
                                <p class="text-gray-300">{{ $address->phone }}</p>
                                <p class="text-gray-300">{{ $address->address }}, {{ $address->city }}, {{ $address->state }} {{ $address->zip_code }}</p>
                                @if($address->is_default)
                                <span class="inline-block bg-green-600 text-white text-xs px-2 py-1 rounded mt-2">Default</span>
                                @endif
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('address.edit', $address) }}" class="text-blue-400 hover:text-blue-300">Edit</a>
                                <form method="POST" action="{{ route('address.destroy', $address) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-400">No addresses added yet.</p>
            @endif
        </div>
    </div>
@endauth
@endsection
