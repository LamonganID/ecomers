 @extends('customers.layouts.app')
@section('title','Profile')
@section('content')
@auth
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold mb-8">My Profile</h1>

            <!-- Personal Information -->
            <div class="bg-gray-800 rounded-lg p-6 mb-8">
                <h2 class="text-xl font-semibold mb-4">Personal Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Name</label>
                        <p class="mt-1 text-lg">{{ $user->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Email</label>
                        <p class="mt-1 text-lg">{{ $user->email }}</p>
                    </div>
                    @if($user->avatar)
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-300">Avatar</label>
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="mt-1 w-20 h-20 rounded-full">
                    </div>
                    @endif
                </div>
            </div>

            <!-- Addresses -->
            <div class="bg-gray-800 rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold">Addresses</h2>
                    <a href="{{ route('address.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Add Address</a>
                @if($user->addresses->count() > 0)
                    <div class="space-y-4">
                        @foreach($user->addresses as $address)
                        <div class="border border-gray-600 rounded p-4">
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
                                    <a href="#" class="text-blue-400 hover:text-blue-300">Edit</a>
                                    <a href="#" class="text-red-400 hover:text-red-300">Delete</a>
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
    </div>
@endauth
@endsection
