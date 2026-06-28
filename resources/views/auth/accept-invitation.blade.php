<!-- resources/views/auth/accept-invitation.blade.php -->
@extends('layouts.auth')

@section('title', 'Terima Invitation - SocialManager')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="glassmorphism rounded-2xl p-8 w-full max-w-xl shadow-lg">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-tie text-primary-600 text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-primary-900">Anda Diundang oleh {{ $invitation->data['leader_name'] }}</h2>
                    <p class="text-sm text-primary-600">Bergabung sebagai team member</p>
                </div>
            </div>
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-50 text-green-700 text-sm font-medium">
                    <i class="fas fa-envelope-open-text mr-2"></i>
                    Invitation Pending
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="bg-primary-50 rounded-xl p-4">
                <p class="text-sm text-primary-700 mb-2">Email</p>
                <p class="font-medium text-primary-900 break-words">{{ $invitation->email }}</p>

                <p class="text-sm text-primary-700 mt-4 mb-2">Jobdesk</p>
                <p class="font-medium text-primary-900">{{ $invitation->data['jobdesk'] }}</p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 flex flex-col justify-between">
                <div>
                    <p class="text-sm text-primary-700 mb-2">Expires</p>
                    <p class="font-medium text-primary-900">{{ $invitation->expires_at->format('d M Y H:i') }} <span class="text-xs text-gray-500">({{ $invitation->expires_at->diffForHumans() }})</span></p>
                </div>

                <div class="mt-4">
                    <p class="text-xs text-gray-600">Password sementara akan terlihat setelah Anda bergabung.</p>
                </div>
            </div>
        </div>

        <!-- Accept Form -->
        <form id="accept-invitation-form" action="{{ route('invitation.accept', $invitation->token) }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-primary-700 text-sm font-medium mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', explode('@', $invitation->email)[0]) }}" required
                       class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300"
                       placeholder="Nama lengkap Anda" aria-label="Nama lengkap">
                <p class="text-primary-600 text-xs mt-1">Nama akan digunakan di profil Anda</p>
            </div>

            <div class="flex items-center space-x-3 mb-6">
                <button id="accept-btn" type="submit" class="flex-1 bg-primary-600 hover:bg-primary-700 text-white py-3 px-4 rounded-lg font-medium transition duration-300 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                    <i class="fas fa-check-circle mr-2"></i>
                    Terima Invitation & Bergabung
                </button>

                <a href="{{ url('/auth/google?invitation=' . $invitation->token) }}" class="flex-1 inline-flex items-center justify-center space-x-3 bg-white border border-gray-200 rounded-lg py-3 px-4 hover:border-gray-300 transition duration-300 shadow-sm hover:shadow">
                    <svg class="w-5 h-5" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <span class="text-gray-700 font-medium text-sm">Continue with Google</span>
                </a>
            </div>

            <p class="text-xs text-gray-500 text-center">Dengan menerima, Anda setuju dengan <a href="#" class="text-primary-600 underline">Syarat & Ketentuan</a>.</p>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('accept-invitation-form');
        const btn = document.getElementById('accept-btn');

        if (!form) return;

        form.addEventListener('submit', function(e) {
            // enhance UX: disable button and add spinner
            btn.disabled = true;
            const original = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menghubungkan...';
        });
    });
</script>
@endsection