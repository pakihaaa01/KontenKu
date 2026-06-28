<!-- resources/views/auth/invitation-expired.blade.php -->
@extends('layouts.auth')

@section('title', 'Invitation Expired - SocialManager')

@section('content')
<div class="glassmorphism rounded-2xl p-8 w-full max-w-md text-center">
    <!-- Logo -->
    <div class="flex items-center justify-center space-x-2 mb-6">
        <i class="fas fa-rocket text-primary-600 text-3xl"></i>
        <span class="text-2xl font-bold text-primary-900">SocialManager</span>
    </div>

    @if($invitation->isExpired())
        <div class="w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full flex items-center justify-center">
            <i class="fas fa-clock text-red-600 text-2xl"></i>
        </div>
        <h2 class="text-xl font-bold text-primary-900 mb-2">Invitation Expired</h2>
        <p class="text-primary-700 mb-6">
            Invitation ini sudah kadaluarsa pada {{ $invitation->expires_at->format('d M Y H:i') }}.
        </p>
    @elseif($invitation->status === 'accepted')
        <div class="w-16 h-16 mx-auto mb-4 bg-green-100 rounded-full flex items-center justify-center">
            <i class="fas fa-check-circle text-green-600 text-2xl"></i>
        </div>
        <h2 class="text-xl font-bold text-primary-900 mb-2">Invitation Already Accepted</h2>
        <p class="text-primary-700 mb-6">
            Invitation ini sudah diterima sebelumnya.
        </p>
    @else
        <div class="w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full flex items-center justify-center">
            <i class="fas fa-times-circle text-red-600 text-2xl"></i>
        </div>
        <h2 class="text-xl font-bold text-primary-900 mb-2">Invalid Invitation</h2>
        <p class="text-primary-700 mb-6">
            Invitation ini tidak valid atau telah dibatalkan.
        </p>
    @endif

    <a href="{{ route('login') }}" class="inline-block bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg transition duration-300">
        <i class="fas fa-sign-in-alt mr-2"></i>
        Go to Login
    </a>

    <p class="text-primary-600 text-sm mt-6">
        Jika Anda merasa ini adalah kesalahan, hubungi leader yang mengundang Anda.
    </p>
</div>
@endsection