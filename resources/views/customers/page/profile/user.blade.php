@extends('customers.layouts.app')
@section('title','Profile')
@section('content')
@auth
    <div class="min-h-screen bg-gradient-to-br from-black via-gray-900 to-black py-16">
        <div class="container mx-auto px-6 md:px-12 lg:px-24" data-aos="fade-up">
            <!-- Header Section -->
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-6xl font-extrabold text-[#D4AF37] mb-4 uppercase tracking-wider font-playfair">
                    My Profile
                </h1>
                <p class="text-gray-400 max-w-2xl mx-auto text-lg">
                    Manage your personal information and addresses with elegance
                </p>
                <div class="w-24 h-1 bg-[#D4AF37] mx-auto mt-6 rounded-full"></div>
            </div>

            <div class="max-w-6xl mx-auto space-y-12">
                <!-- Personal Information Card -->
                <div class="bg-gradient-to-r from-gray-900/80 to-black/80 backdrop-blur-sm border border-[#D4AF37]/20 rounded-2xl p-8 shadow-2xl" data-aos="fade-right">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-[#D4AF37]/20 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-[#D4AF37] font-playfair">Personal Information</h2>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            <div class="bg-black/40 rounded-xl p-6 border border-gray-700/50">
                                <label class="block text-sm font-medium text-[#D4AF37] uppercase tracking-wide mb-2">Full Name</label>
                                <p class="text-xl text-white font-semibold">{{ $user->name }}</p>
                            </div>
                            <div class="bg-black/40 rounded-xl p-6 border border-gray-700/50">
                                <label class="block text-sm font-medium text-[#D4AF37] uppercase tracking-wide mb-2">Email Address</label>
                                <p class="text-xl text-white font-semibold">{{ $user->email }}</p>
                            </div>
                        </div>

                        @if($user->avatar)
                        <div class="bg-black/40 rounded-xl p-6 border border-gray-700/50 flex flex-col items-center justify-center">
                            <label class="block text-sm font-medium text-[#D4AF37] uppercase tracking-wide mb-4">Profile Avatar</label>
                            <div class="relative">
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="w-32 h-32 rounded-full border-4 border-[#D4AF37]/50 shadow-2xl">
                                <div class="absolute inset-0 rounded-full bg-[#D4AF37]/10"></div>
                            </div>
                        </div>
                        @else
                        <div class="bg-black/40 rounded-xl p-6 border border-gray-700/50 flex flex-col items-center justify-center">
                            <div class="w-32 h-32 bg-[#D4AF37]/20 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-16 h-16 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <p class="text-gray-400 text-center">No avatar uploaded</p>
                        </div>
                        @endif
                    </div>

                    <div class="mt-8 flex justify-end">
                        <a href="{{ route('profile.edit', $user) }}" class="bg-[#D4AF37] hover:bg-[#b8952c] text-black px-8 py-3 rounded-full font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            Edit Profile
                        </a>
                    </div>
                </div>

                <!-- Addresses Section -->
                <div class="bg-gradient-to-r from-gray-900/80 to-black/80 backdrop-blur-sm border border-[#D4AF37]/20 rounded-2xl p-8 shadow-2xl" data-aos="fade-left">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-[#D4AF37]/20 rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-[#D4AF37] font-playfair">My Addresses</h2>
                        </div>
                        <a href="{{ route('address.create') }}" class="bg-[#D4AF37] hover:bg-[#b8952c] text-black px-6 py-3 rounded-full font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Add Address
                        </a>
                    </div>

                    @if($user->addresses->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($user->addresses as $address)
                            <div class="bg-black/40 rounded-xl p-6 border border-gray-700/50 hover:border-[#D4AF37]/50 transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                <div class="flex justify-between items-start mb-4">
                                    <h3 class="text-lg font-bold text-[#D4AF37]">{{ $address->label ?: 'Address' }}</h3>
                                    @if($address->is_default)
                                    <span class="bg-[#D4AF37] text-black text-xs px-3 py-1 rounded-full font-semibold">Default</span>
                                    @endif
                                </div>

                                <div class="space-y-2 text-gray-300">
                                    <p class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        {{ $address->recipient_name }}
                                    </p>
                                    <p class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                        </svg>
                                        {{ $address->phone }}
                                    </p>
                                    <p class="flex items-start">
                                        <svg class="w-4 h-4 mr-2 mt-0.5 text-[#D4AF37] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <span>{{ $address->address }}, {{ $address->city }}, {{ $address->state }} {{ $address->zip_code }}</span>
                                    </p>
                                </div>

                                <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-gray-700/50">
                                    <a href="{{ route('address.edit', $address) }}" class="text-[#D4AF37] hover:text-yellow-400 font-medium transition-colors">Edit</a>
                                    <form method="POST" action="{{ route('address.destroy', $address) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 font-medium transition-colors" onclick="return confirm('Are you sure you want to delete this address?')">Delete</button>
                                    </form>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="w-24 h-24 bg-[#D4AF37]/10 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-12 h-12 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-300 mb-2">No Addresses Yet</h3>
                            <p class="text-gray-500 mb-6">Add your first address to start shopping with ease</p>
                            <a href="{{ route('address.create') }}" class="bg-[#D4AF37] hover:bg-[#b8952c] text-black px-8 py-3 rounded-full font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 inline-block">
                                Add Your First Address
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endauth
@endsection

@push('head')
<style>
    .font-playfair {
        font-family: 'Playfair Display', serif;
    }
</style>
@endpush
