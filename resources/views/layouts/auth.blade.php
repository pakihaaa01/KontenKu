@extends('layouts.app')

@section('content')
<div class="relative min-h-screen flex items-center justify-center py-12 px-4">
    <!-- Auth Card -->
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="flex items-center justify-center space-x-2 mb-4">
                <i class="fas fa-rocket text-primary-600 text-3xl"></i>
                <span class="text-2xl font-bold text-primary-900">KontenKu</span>
            </div>
            <p class="text-primary-700">Kelola media sosial dengan tim Anda</p>
        </div>

        <!-- Auth Tabs -->
        <div class="glassmorphism rounded-2xl overflow-hidden mb-6">
            <div class="flex">
                <a href="{{ route('login') }}" class="flex-1 py-4 text-center font-medium text-primary-700 transition duration-300 {{ Request::is('login') ? 'bg-white/50' : '' }}">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="flex-1 py-4 text-center font-medium text-primary-700 transition duration-300 {{ Request::is('register') ? 'bg-white/50' : '' }}">
                    Daftar
                </a>
            </div>
        </div>

        @yield('auth-content')
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Pastikan jQuery sudah loaded
    if (typeof jQuery === 'undefined') {
        console.error('jQuery is not loaded!');
    } else {
        console.log('jQuery version:', jQuery.fn.jquery);
    }

    jQuery(document).ready(function($) {
        console.log('Auth script loaded successfully');

        // Toggle password visibility
        $('.toggle-password').on('click', function() {
            const target = $(this).data('target');
            const input = $('#' + target);
            const icon = $(this).find('i');
            
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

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
            
            // Reset all bars
            bars.removeClass('bg-red-500 bg-yellow-500 bg-green-500 bg-gray-300');
            bars.addClass('bg-gray-300');
            
            // Update bars based on strength
            if (strength > 0) {
                bars.slice(0, strength).removeClass('bg-gray-300');
            }
            
            // Set colors and text based on strength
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
        // $('form').on('submit', function(e) {
        //     let isValid = true;
        //     const form = $(this);
            
        //     // Clear previous errors
        //     form.find('.error-message').remove();
        //     form.find('input').removeClass('border-red-500');
        //     form.find('.field-error').remove();
            
        //     // Validate required fields
        //     form.find('input[required]').each(function() {
        //         if (!$(this).val().trim()) {
        //             isValid = false;
        //             $(this).addClass('border-red-500');
        //             showFieldError($(this), 'Field ini wajib diisi');
        //         }
        //     });
            
        //     // Additional validation for register form
        //     if (form.attr('action').includes('register')) {
        //         const password = $('#password').val();
        //         const confirmPassword = $('#password-confirm').val();
                
        //         if (password && password.length < 8) {
        //             isValid = false;
        //             $('#password').addClass('border-red-500');
        //             showFieldError($('#password'), 'Password minimal 8 karakter');
        //         }
                
        //         if (password !== confirmPassword) {
        //             isValid = false;
        //             $('#password-confirm').addClass('border-red-500');
        //             showFieldError($('#password-confirm'), 'Password tidak cocok');
        //         }
                
        //         if (!$('#terms').is(':checked')) {
        //             isValid = false;
        //             $('#terms').addClass('border-red-500');
        //             showFieldError($('#terms'), 'Anda harus menyetujui syarat dan ketentuan');
        //         }
        //     }
            
        //     if (!isValid) {
        //         e.preventDefault();
        //         form.prepend('<div class="error-message bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">Harap perbaiki error di atas sebelum melanjutkan.</div>');
        //     }
        // });

        function showFieldError(field, message) {
            const formGroup = field.closest('.form-group');
            if (formGroup.find('.field-error').length === 0) {
                formGroup.append(`<p class="field-error mt-1 text-sm text-red-600">${message}</p>`);
            }
        }

        // Initialize strength indicator for existing values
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