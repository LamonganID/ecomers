<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.auth')] class extends Component {
    // State properties
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    public function authenticate()
    {
        // Validasi input
        $this->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Coba otentikasi
        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $this->addError('email', trans('auth.failed'));
            return;
        }

        // Periksa ROLE secara eksplisit
        $user = Auth::user();
        if ($user->role->name !== 'customer') {
            Auth::logout(); // Logout jika bukan pelanggan
            $this->addError('email', 'Akses dibatasi untuk pelanggan.');
            return;
        }

        session()->regenerate();

        // REDIRECT KE HALAMAN PELANGGAN
        $this->redirect(route('home'));
    }
}; ?>

<div class="flex flex-col gap-6">
    <x-auth-header :title="__('Log in to your account')" :description="__('Enter your email and password below to log in')" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form method="POST" wire:submit="authenticate" class="flex flex-col gap-6">
        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-stone-400">{{ __('Email address') }}</label>
            <input id="email" type="email" wire:model="email" required autofocus autocomplete="email" placeholder="email@example.com" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <!-- Password -->
        <div class="relative">
            <label for="password" class="block text-sm font-medium text-gray-400">{{ __('Password') }}</label>
            <input id="password" type="password" wire:model="password" required autocomplete="current-password" placeholder="{{ __('Password') }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" wire:navigate class="absolute right-0 top-0 text-sm text-indigo-600 hover:text-indigo-900">{{ __('Forgot your password?') }}</a>
            @endif
        </div>

        <!-- Remember Me -->
        <div>
            <label class="flex items-center">
                <input type="checkbox" wire:model="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-offset-0 focus:ring-indigo-200 focus:ring-opacity-50">
                <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" data-test="login-button">
                {{ __('Log in') }}
            </button>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Don\'t have an account?') }}</span>
            <a href="{{ route('register') }}" wire:navigate class="text-indigo-600 hover:text-indigo-900">{{ __('Sign up') }}</a>
        </div>
    @endif
</div>

