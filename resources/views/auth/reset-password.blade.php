@extends('layouts.auth')

@section('title', 'Reset Password - SocialManager')

@section('auth-content')
<div class="glassmorphism rounded-2xl p-8 w-full max-w-md">
    <!-- Logo -->
    <div class="text-center mb-8">
        <div class="flex items-center justify-center space-x-2 mb-4">
            <i class="fas fa-rocket text-primary-600 text-3xl"></i>
            <span class="text-2xl font-bold text-primary-900">SocialManager</span>
        </div>
        <p class="text-primary-700">Buat password baru untuk akun Anda</p>
    </div>

    <h2 class="text-2xl font-bold text-primary-900 mb-6">Reset Password</h2>

    <!-- Reset Password Form -->
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        
        <!-- Token Hidden Input -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Input -->
        <div class="form-group mb-4">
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
                    value="{{ old('email', $request->email) }}" 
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

        <!-- Password Input -->
        <div class="form-group mb-4">
            <label for="password" class="block text-primary-700 text-sm font-medium mb-2">
                Password Baru
                <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-primary-400"></i>
                </div>
                <input 
                    id="password" 
                    type="password" 
                    name="password" 
                    required 
                    autocomplete="new-password"
                    class="w-full pl-10 pr-10 py-3 bg-white/70 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 password-input @error('password') border-red-500 @enderror" 
                    placeholder="Masukkan password baru"
                >
                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center toggle-password" data-target="password">
                    <i class="fas fa-eye text-primary-400"></i>
                </button>
            </div>
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
            
            <!-- Password strength indicator -->
            <div class="password-strength mt-2">
                <div class="flex space-x-1 mb-1">
                    <div class="strength-bar flex-1 h-2 bg-gray-300 rounded transition-colors duration-300"></div>
                    <div class="strength-bar flex-1 h-2 bg-gray-300 rounded transition-colors duration-300"></div>
                    <div class="strength-bar flex-1 h-2 bg-gray-300 rounded transition-colors duration-300"></div>
                    <div class="strength-bar flex-1 h-2 bg-gray-300 rounded transition-colors duration-300"></div>
                </div>
                <p class="strength-text text-xs text-gray-600">Kekuatan password</p>
            </div>
        </div>

        <!-- Password Confirmation Input -->
        <div class="form-group mb-6">
            <label for="password_confirmation" class="block text-primary-700 text-sm font-medium mb-2">
                Konfirmasi Password Baru
                <span class="text-red-500">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-primary-400"></i>
                </div>
                <input 
                    id="password_confirmation" 
                    type="password" 
                    name="password_confirmation" 
                    required 
                    autocomplete="new-password"
                    class="w-full pl-10 pr-10 py-3 bg-white/70 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 password-confirm-input" 
                    placeholder="Ulangi password baru"
                    data-password-field="password"
                >
                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center toggle-password" data-target="password_confirmation">
                    <i class="fas fa-eye text-primary-400"></i>
                </button>
            </div>
            <p class="password-match-error mt-1 text-sm text-red-600 hidden">Password tidak cocok</p>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white py-3 px-4 rounded-lg font-medium transition duration-300 focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 mb-4">
            <i class="fas fa-sync-alt mr-2"></i>
            Reset Password
        </button>
    </form>

    <!-- Back to Login -->
    <div class="text-center">
        <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-500 transition duration-300 text-sm">
            <i class="fas fa-arrow-left mr-1"></i>
            Kembali ke halaman login
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
    jQuery(document).ready(function($) {
        // Password strength indicator
        $(document).on('input', '.password-input', function() {
            const password = $(this).val();
            const strength = checkPasswordStrength(password);
            updatePasswordStrengthIndicator($(this), strength);
        });

        // Confirm password validation
        $(document).on('input', '.password-confirm-input', function() {
            const passwordField = $(this).data('password-field');
            const password = $('#' + passwordField).val();
            const confirmPassword = $(this).val();
            
            if (confirmPassword && password !== confirmPassword) {
                $(this).addClass('border-red-500').removeClass('border-green-500');
                $(this).closest('.form-group').find('.password-match-error').removeClass('hidden');
            } else if (confirmPassword) {
                $(this).removeClass('border-red-500').addClass('border-green-500');
                $(this).closest('.form-group').find('.password-match-error').addClass('hidden');
            } else {
                $(this).removeClass('border-red-500 border-green-500');
                $(this).closest('.form-group').find('.password-match-error').addClass('hidden');
            }
        });

        function checkPasswordStrength(password) {
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;
            
            return strength;
        }

        function updatePasswordStrengthIndicator(input, strength) {
            const formGroup = input.closest('.form-group');
            const indicator = formGroup.find('.password-strength');
            const bars = indicator.find('.strength-bar');
            const text = indicator.find('.strength-text');
            
            bars.removeClass('bg-red-500 bg-yellow-500 bg-green-500 bg-gray-300');
            bars.addClass('bg-gray-300');
            
            if (strength > 0) {
                bars.slice(0, strength).removeClass('bg-gray-300');
            }
            
            if (strength === 0) {
                bars.eq(0).addClass('bg-red-500');
                text.text('Sangat Lemah').removeClass('text-red-500 text-yellow-600 text-green-600 text-gray-600').addClass('text-red-600');
            } else if (strength === 1) {
                bars.slice(0, 1).addClass('bg-red-500');
                text.text('Lemah').removeClass('text-red-500 text-yellow-600 text-green-600 text-gray-600').addClass('text-red-500');
            } else if (strength === 2) {
                bars.slice(0, 2).addClass('bg-red-500');
                text.text('Cukup').removeClass('text-red-500 text-yellow-600 text-green-600 text-gray-600').addClass('text-red-500');
            } else if (strength === 3) {
                bars.slice(0, 3).addClass('bg-yellow-500');
                text.text('Sedang').removeClass('text-red-500 text-yellow-600 text-green-600 text-gray-600').addClass('text-yellow-600');
            } else if (strength === 4) {
                bars.slice(0, 4).addClass('bg-green-500');
                text.text('Kuat').removeClass('text-red-500 text-yellow-600 text-green-600 text-gray-600').addClass('text-green-600');
            }
        }

        // Form validation
        $('form').on('submit', function(e) {
            let isValid = true;
            const form = $(this);
            
            form.find('.error-message').remove();
            form.find('input').removeClass('border-red-500');
            form.find('.field-error').remove();
            
            // Validate required fields
            form.find('input[required]').each(function() {
                if (!$(this).val().trim()) {
                    isValid = false;
                    $(this).addClass('border-red-500');
                    showFieldError($(this), 'Field ini wajib diisi');
                }
            });
            
            // Validate password match
            const password = $('#password').val();
            const confirmPassword = $('#password_confirmation').val();
            
            if (password && password.length < 8) {
                isValid = false;
                $('#password').addClass('border-red-500');
                showFieldError($('#password'), 'Password minimal 8 karakter');
            }
            
            if (password !== confirmPassword) {
                isValid = false;
                $('#password_confirmation').addClass('border-red-500');
                showFieldError($('#password_confirmation'), 'Password tidak cocok');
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

        // Initialize strength indicator
        $('.password-input').each(function() {
            const password = $(this).val();
            if (password) {
                const strength = checkPasswordStrength(password);
                updatePasswordStrengthIndicator($(this), strength);
            }
        });
    });
</script>
@endpush