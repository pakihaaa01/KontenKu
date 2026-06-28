@extends('layouts.auth')

@section('title', 'Lupa Password - KontenKu')

@section('auth-content')
<div class="glassmorphism rounded-2xl p-8 w-full max-w-md">

    <h2 class="text-2xl font-bold text-primary-900 mb-2">Lupa Password?</h2>
    <p class="text-primary-700 mb-6">
        Masukkan email Anda dan kami akan mengirimkan link untuk reset password.
    </p>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('status') }}
            </div>
        </div>
    @endif

    <!-- Forgot Password Form -->
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        
        <!-- Email Input -->
        <div class="form-group mb-6">
            <label for="email" class="block text-primary-700 text-sm font-medium mb-2">
                Email
                <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-primary-400"></i>
                </div>
                <input 
                    id="email" 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autocomplete="email" 
                    autofocus
                    class="w-full pl-10 pr-4 py-3 bg-white/70 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('email') border-red-500 @enderror" 
                    placeholder="email@example.com"
                >
            </div>
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white py-3 px-4 rounded-lg font-medium transition duration-300 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 mb-4">
            <i class="fas fa-paper-plane mr-2"></i>
            Kirim Link Reset Password
        </button>
    </form>

</div>
@endsection

@push('scripts')
<script>
    jQuery(document).ready(function($) {
        // Form validation
        $('form').on('submit', function(e) {
            let isValid = true;
            const form = $(this);
            
            // Clear previous errors
            form.find('.error-message').remove();
            form.find('input').removeClass('border-red-500');
            form.find('.field-error').remove();
            
            // Validate email
            const email = $('#email').val();
            if (!email.trim()) {
                isValid = false;
                $('#email').addClass('border-red-500');
                showFieldError($('#email'), 'Email wajib diisi');
            } else if (!isValidEmail(email)) {
                isValid = false;
                $('#email').addClass('border-red-500');
                showFieldError($('#email'), 'Format email tidak valid');
            }
            
            if (!isValid) {
                e.preventDefault();
                form.prepend('<div class="error-message bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">Harap perbaiki error di atas sebelum melanjutkan.</div>');
            }
        });

        function showFieldError(field, message) {
            const formGroup = field.closest('.form-group');
            if (formGroup.find('.field-error').length === 0) {
                formGroup.append(`<p class="field-error mt-1 text-sm text-red-600">${message}</p>`);
            }
        }

        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Auto focus on email field
        $('#email').focus();
    });
</script>
@endpush