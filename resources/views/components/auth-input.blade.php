@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'type' => 'text',
    'placeholder' => '',
    'required' => false,
    'icon' => '',
    'value' => '',
    'error' => null,
    'togglePassword' => false,
    'passwordField' => null
])

<div class="form-group mb-4">
    @if($label)
        <label for="{{ $id }}" class="block text-primary-700 text-sm font-medium mb-2">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif
    
    <div class="relative">
        @if($icon)
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="{{ $icon }} text-primary-400"></i>
            </div>
        @endif
        
        <input 
            id="{{ $id }}" 
            type="{{ $type }}" 
            name="{{ $name }}" 
            value="{{ old($name, $value) }}" 
            @if($required) required @endif
            placeholder="{{ $placeholder }}"
            @if($passwordField) data-password-field="{{ $passwordField }}" @endif
            class="w-full py-3 bg-white/70 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 
                   @if($icon) pl-10 @else pl-4 @endif 
                   @if($togglePassword) pr-10 @else pr-4 @endif
                   {{ $error ? 'border-red-500' : '' }}
                   @if($togglePassword && !$passwordField) password-input @endif
                   @if($passwordField) password-confirm-input @endif"
            {{ $attributes }}
        >
        
        @if($togglePassword)
            <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center toggle-password" data-target="{{ $id }}">
                <i class="fas fa-eye text-primary-400"></i>
            </button>
        @endif
    </div>
    
    @if($error)
        <p class="mt-1 text-sm text-red-600">{{ $error }}</p>
    @endif
    
    <!-- Password strength indicator - HANYA untuk password field utama -->
    @if($togglePassword && $type === 'password' && !$passwordField)
        <div class="password-strength mt-2">
            <div class="flex space-x-1 mb-1">
                <div class="strength-bar flex-1 h-2 bg-gray-300 rounded transition-colors duration-300"></div>
                <div class="strength-bar flex-1 h-2 bg-gray-300 rounded transition-colors duration-300"></div>
                <div class="strength-bar flex-1 h-2 bg-gray-300 rounded transition-colors duration-300"></div>
                <div class="strength-bar flex-1 h-2 bg-gray-300 rounded transition-colors duration-300"></div>
            </div>
            <p class="strength-text text-xs text-gray-600">Kekuatan password</p>
        </div>
    @endif
    
    <!-- Password match error -->
    @if($passwordField)
        <p class="password-match-error mt-1 text-sm text-red-600 hidden">Password tidak cocok</p>
    @endif
</div>