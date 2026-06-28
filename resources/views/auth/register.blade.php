@extends('layouts.auth')

@section('title', 'Register - SocialManager')

@section('auth-content')
<div id="register-form" class="glassmorphism rounded-2xl p-8">
    <h2 class="text-2xl font-bold text-primary-900 mb-6">Daftar Akun Leader</h2>
    
    <!-- Google Register Button -->
    <!-- Google Login Button - Updated Style -->
    <a href="{{ url('/auth/google') }}" class="w-full flex items-center justify-center space-x-3 bg-white border border-gray-300 rounded-lg py-3 px-4 mb-6 hover:bg-gray-50 transition duration-300 shadow-sm">
        <svg class="w-5 h-5" viewBox="0 0 24 24">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
        </svg>
        <span class="text-gray-700 font-medium text-sm">Daftar dengan Google</span>
    </a>
    
    <div class="flex items-center my-6">
        <div class="flex-1 border-t border-gray-300"></div>
        <span class="mx-4 text-gray-500 text-sm">atau</span>
        <div class="flex-1 border-t border-gray-300"></div>
    </div>

    <!-- Manual Register Form -->
    <form method="POST" action="{{ route('register') }}">
        @csrf
        
        <!-- Name Input -->
        <x-auth-input 
            id="name"
            name="name"
            type="text"
            label="Nama Lengkap"
            placeholder="Nama lengkap Anda"
            icon="fas fa-user"
            value="{{ old('name') }}"
            error="{{ $errors->first('name') }}"
        />

        <!-- Email Input -->
        <x-auth-input 
            id="email"
            name="email"
            type="email"
            label="Email"
            placeholder="email@example.com"
            icon="fas fa-envelope"
            value="{{ old('email') }}"
            error="{{ $errors->first('email') }}"
        />

        <!-- Password Input -->
        <x-auth-input 
            id="password"
            name="password"
            type="password"
            label="Password"
            placeholder="Buat password"
            icon="fas fa-lock"
            togglePassword="true"
            error="{{ $errors->first('password') }}"
        />

        <!-- Password Confirmation Input -->
        <x-auth-input 
            id="password-confirm"
            name="password_confirmation"
            type="password"
            label="Konfirmasi Password"
            placeholder="Ulangi password"
            icon="fas fa-lock"
            togglePassword="true"
            passwordField="password"
        />

        <!-- Terms Agreement -->
        <div class="mb-6">
            <div class="flex items-start">
                <input 
                    id="terms" 
                    name="terms" 
                    type="checkbox" 
                    class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded mt-1"
                >
                <label for="terms" class="ml-2 block text-sm text-primary-700">
                    Saya menyetujui <a href="#" class="text-primary-600 hover:text-primary-500 underline">Syarat & Ketentuan</a> dan <a href="#" class="text-primary-600 hover:text-primary-500 underline">Kebijakan Privasi</a>
                </label>
            </div>
            @error('terms')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white py-3 px-4 rounded-lg font-medium transition duration-300 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
            Daftar Akun
        </button>
    </form>

    <!-- Email Verification Note -->
    <p class="mt-4 text-sm text-primary-600 text-center">
        Setelah mendaftar, kami akan mengirimkan link verifikasi ke email Anda.
    </p>
</div>
@endsection