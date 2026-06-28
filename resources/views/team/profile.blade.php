@extends('layouts.dashboard')

@section('title', 'Profile Team - SocialManager')
@section('page-title', 'Profile Team')
@section('page-description', 'Informasi profil dan akun Anda')

@section('content')
<div class="space-y-6">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Terjadi kesalahan!</strong>
            <ul class="mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="glassmorphism rounded-2xl p-6">
        <!-- Header with Toggle Button -->
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center space-x-6">
                <div class="w-24 h-24 bg-primary-100 rounded-full flex items-center justify-center text-4xl text-primary-600">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-primary-900">{{ $user->name }}</h3>
                    <p class="text-primary-600">{{ $user->email }}</p>
                    <div class="mt-2 inline-flex items-center px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                        <i class="fas fa-check-circle mr-2"></i>
                        Team Member
                    </div>
                </div>
            </div>
            
            <!-- Edit Button (only show in view mode) -->
            @if(!request()->has('edit'))
                <button onclick="toggleEditMode()" class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition duration-300">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Profile
                </button>
            @endif
        </div>

        @if(request()->has('edit'))
            <!-- EDIT MODE FORM -->
            <form method="POST" action="{{ route('team.profile.update') }}" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name Field -->
                    <div class="bg-white/30 rounded-xl p-4 border border-white/50">
                        <label for="name" class="block text-sm font-medium text-primary-900 mb-2">
                            <i class="fas fa-user mr-2"></i>Nama Lengkap
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $user->name) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                               required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div class="bg-white/30 rounded-xl p-4 border border-white/50">
                        <label for="email" class="block text-sm font-medium text-primary-900 mb-2">
                            <i class="fas fa-envelope mr-2"></i>Email
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', $user->email) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                               required>
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Jobdesk Field -->
                <div class="bg-white/30 rounded-xl p-4 border border-white/50">
                    <label for="jobdesk" class="block text-sm font-medium text-primary-900 mb-2">
                        <i class="fas fa-briefcase mr-2"></i>Jobdesk
                    </label>
                    <textarea id="jobdesk" 
                              name="jobdesk" 
                              rows="4"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                              placeholder="Deskripsi pekerjaan dan tanggung jawab Anda">{{ old('jobdesk', $team->jobdesk) }}</textarea>
                    @error('jobdesk')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- WhatsApp Number Field -->
                <div class="bg-white/30 rounded-xl p-4 border border-white/50">
                    <label for="whatsapp_number" class="block text-sm font-medium text-primary-900 mb-2">
                        <i class="fab fa-whatsapp mr-2"></i>Nomor WhatsApp
                    </label>
                    <input type="tel" 
                           id="whatsapp_number" 
                           name="whatsapp_number" 
                           value="{{ old('whatsapp_number', $user->whatsapp_number) }}"
                           placeholder="+6281234567890"
                           pattern="^\+[0-9]{10,15}$"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                           title="Format: +6281234567890 (dengan kode negara)">
                    <p class="mt-1 text-xs text-gray-600">
                        <i class="fas fa-info-circle mr-1"></i>
                        Nomor ini akan digunakan untuk semua reminder WhatsApp. 
                        Gunakan format internasional dengan kode negara (contoh: +6281234567890)
                    </p>
                    @error('whatsapp_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-4">
                    <a href="{{ route('team.profile') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition duration-300">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit" 
                            id="saveBtn"
                            class="inline-flex items-center px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition duration-300">
                        <i class="fas fa-save mr-2"></i>
                        Save Changes
                    </button>
                </div>
            </form>
        @else
            <!-- VIEW MODE -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white/30 rounded-xl p-4 border border-white/50">
                    <h4 class="font-semibold text-primary-900 mb-2">Informasi Pekerjaan</h4>
                    <div class="space-y-2">
                        <div>
                            <span class="text-gray-500 text-sm">Jobdesk</span>
                            <p class="font-medium text-primary-800">{{ $team->jobdesk ?: 'Belum diisi' }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white/30 rounded-xl p-4 border border-white/50">
                    <h4 class="font-semibold text-primary-900 mb-2">Informasi Login</h4>
                    <div class="space-y-2">
                        <div>
                            <span class="text-gray-500 text-sm">Password Saat Ini</span>
                            <p class="font-medium text-primary-800 font-mono">{{ $team->readable_password }}</p>
                            <p class="text-xs text-red-500 mt-1">* Password ini diset oleh Leader Anda</p>
                        </div>
                    </div>
                </div>

                <!-- WhatsApp Number Info -->
                <div class="bg-white/30 rounded-xl p-4 border border-white/50 md:col-span-2">
                    <h4 class="font-semibold text-primary-900 mb-2">
                        <i class="fab fa-whatsapp mr-2 text-green-500"></i>WhatsApp Reminder
                    </h4>
                    <div class="space-y-2">
                        <div>
                            <span class="text-gray-500 text-sm">Nomor WhatsApp</span>
                            <p class="font-medium text-primary-800">
                                @if($user->whatsapp_number)
                                    <span class="text-green-600">{{ $user->whatsapp_number }}</span>
                                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full ml-2">
                                        <i class="fas fa-check mr-1"></i>Siap Digunakan
                                    </span>
                                @else
                                    <span class="text-red-600">Belum diatur</span>
                                    <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full ml-2">
                                        <i class="fas fa-exclamation mr-1"></i>Diperlukan untuk Reminder
                                    </span>
                                @endif
                            </p>
                            @if(!$user->whatsapp_number)
                                <p class="text-xs text-orange-600 mt-1">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Silakan edit profile untuk menambahkan nomor WhatsApp agar bisa menerima reminder.
                                </p>
                            @else
                                <p class="text-xs text-gray-600 mt-1">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Nomor ini akan digunakan otomatis untuk semua reminder WhatsApp.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function toggleEditMode() {
    const currentUrl = new URL(window.location);
    currentUrl.searchParams.set('edit', '1');
    window.location.href = currentUrl.toString();
}

// Auto-hide success/error messages after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('[role="alert"]');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 5000);
    });
});
</script>
@endsection
