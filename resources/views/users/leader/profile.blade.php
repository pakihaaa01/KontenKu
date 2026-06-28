@extends('layouts.dashboard')

@section('title', 'Profile - SocialManager')
@section('page-title', 'Profile Settings')
@section('page-description', 'Kelola data profil dan pengaturan akun')

@section('content')
    <div class="space-y-6">
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">
                            Terdapat {{ $errors->count() }} error dalam pengisian form
                        </h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Profile Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="glassmorphism rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-primary-900 mb-4">Informasi Profil</h3>

                    <form action="{{ route('leader.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-primary-700 text-sm font-medium mb-2">Nama Lengkap *</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                                    class="w-full bg-white/70 border {{ $errors->has('name') ? 'border-red-300' : 'border-gray-300' }} rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-primary-700 text-sm font-medium mb-2">Email *</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                                    class="w-full bg-white/70 border {{ $errors->has('email') ? 'border-red-300' : 'border-gray-300' }} rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block text-primary-700 text-sm font-medium mb-2">Username TikTok</label>
                                <input type="text" name="tiktok_username"
                                    value="{{ old('tiktok_username', $leaderProfile->tiktok_username ?? '') }}"
                                    class="w-full bg-white/70 border {{ $errors->has('tiktok_username') ? 'border-red-300' : 'border-gray-300' }} rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300"
                                    placeholder="@username">
                                @error('tiktok_username')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-primary-700 text-sm font-medium mb-2">Username Instagram</label>
                                <input type="text" name="instagram_username"
                                    value="{{ old('instagram_username', $leaderProfile->instagram_username ?? '') }}"
                                    class="w-full bg-white/70 border {{ $errors->has('instagram_username') ? 'border-red-300' : 'border-gray-300' }} rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300"
                                    placeholder="@username">
                                @error('instagram_username')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-primary-700 text-sm font-medium mb-2">Niche Akun</label>
                            <select name="niche_id"
                                class="w-full bg-white/70 border {{ $errors->has('niche_id') ? 'border-red-300' : 'border-gray-300' }} rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300">
                                <option value="">Pilih niche...</option>
                                @foreach($niches as $niche)
                                    <option value="{{ $niche->id }}" {{ (old('niche_id', $leaderProfile->niche_id ?? '') == $niche->id) ? 'selected' : '' }}>
                                        {{ $niche->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('niche_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-4">
                            <label class="block text-primary-700 text-sm font-medium mb-2">Foto Profil</label>
                            <input type="file" name="photo_profile"
                                class="w-full bg-white/70 border {{ $errors->has('photo_profile') ? 'border-red-300' : 'border-gray-300' }} rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300">
                            @error('photo_profile')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            @if($user->photo_profile)
                                <p class="text-sm text-primary-600 mt-2">Foto saat ini: {{ basename($user->photo_profile) }}</p>
                            @endif
                        </div>

                        <div class="flex justify-end mt-6">
                            <button type="submit"
                                class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg transition duration-300">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Account Security -->
                <div class="glassmorphism rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-primary-900 mb-4">Keamanan Akun</h3>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-white/30 rounded-lg">
                            <div>
                                <p class="font-medium text-primary-900">Password</p>
                                <p class="text-sm text-primary-600">Terakhir diubah {{ $user->updated_at->diffForHumans() }}
                                </p>
                            </div>
                            <button onclick="openPasswordModal()"
                                class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg transition duration-300">
                                Ubah Password
                            </button>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-white/30 rounded-lg">
                            <div>
                                <p class="font-medium text-primary-900">Login dengan Google</p>
                                <p class="text-sm text-primary-600">
                                    {{ $user->google_id ? 'Terhubung' : 'Tidak terhubung' }}
                                </p>
                            </div>
                            @if($user->google_id)
                                <form action="{{ route('leader.profile.disconnect-google') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-300">
                                        Putuskan
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('leader.profile.connect-google') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg transition duration-300 flex items-center space-x-2">
                                        <i class="fab fa-google"></i>
                                        <span>Hubungkan</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Profile Card -->
                <div class="glassmorphism rounded-2xl p-6 text-center">
                    <div
                        class="w-24 h-24 mx-auto mb-4 bg-gradient-to-r from-primary-500 to-primary-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                        @if($user->photo_profile)
                            <img src="{{ Storage::url($user->photo_profile) }}" alt="Profile"
                                class="w-24 h-24 rounded-full object-cover">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>

                    <h3 class="text-xl font-bold text-primary-900">{{ $user->name }}</h3>
                    <p class="text-primary-600 mb-2">Leader Account</p>

                    <div class="flex items-center justify-center space-x-1 text-yellow-400 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>

                    <div class="space-y-3 text-sm text-primary-700">
                        <div class="flex justify-between">
                            <span>Bergabung:</span>
                            <span class="font-medium">{{ $user->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Total Teams:</span>
                            <span class="font-medium">{{ $totalTeamMembers ?? 0 }}/5</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Status:</span>
                            <span class="font-medium {{ $user->is_active ? 'text-green-600' : 'text-red-600' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                    </div>

                    <label for="photoUpload"
                        class="w-full mt-4 bg-white border border-gray-300 hover:bg-gray-50 text-primary-700 py-2 rounded-lg transition duration-300 cursor-pointer inline-block">
                        <i class="fas fa-camera mr-2"></i>
                        Ubah Foto
                    </label>
                    <input type="file" id="photoUpload" name="photo_profile" class="hidden" form="profileForm">
                </div>

                <!-- Account Preview -->
                <div class="glassmorphism rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-primary-900 mb-4">Preview Akun</h3>

                    <div class="space-y-4">
                        @if($leaderProfile && $leaderProfile->tiktok_username)
                            <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl p-4 text-white">
                                <div class="flex items-center space-x-3 mb-3">
                                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                                        <i class="fab fa-tiktok"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold">{{ $leaderProfile->tiktok_username }}</p>
                                        <p class="text-white/80 text-sm">125K followers</p>
                                    </div>
                                </div>
                                <div class="grid grid-cols-3 gap-2 text-center text-sm">
                                    <div>
                                        <p class="font-bold">45.2K</p>
                                        <p class="text-white/80">Views</p>
                                    </div>
                                    <div>
                                        <p class="font-bold">3.4K</p>
                                        <p class="text-white/80">Likes</p>
                                    </div>
                                    <div>
                                        <p class="font-bold">7.5%</p>
                                        <p class="text-white/80">Engagement</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($leaderProfile && $leaderProfile->instagram_username)
                            <div class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl p-4 text-white">
                                <div class="flex items-center space-x-3 mb-3">
                                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                                        <i class="fab fa-instagram"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold">{{ $leaderProfile->instagram_username }}</p>
                                        <p class="text-white/80 text-sm">58K followers</p>
                                    </div>
                                </div>
                                <div class="grid grid-cols-3 gap-2 text-center text-sm">
                                    <div>
                                        <p class="font-bold">28.7K</p>
                                        <p class="text-white/80">Reach</p>
                                    </div>
                                    <div>
                                        <p class="font-bold">2.1K</p>
                                        <p class="text-white/80">Likes</p>
                                    </div>
                                    <div>
                                        <p class="font-bold">4.8%</p>
                                        <p class="text-white/80">Engagement</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if(!$leaderProfile || (!$leaderProfile->tiktok_username && !$leaderProfile->instagram_username))
                            <div class="text-center py-4 text-primary-600">
                                <i class="fas fa-share-alt text-2xl mb-2"></i>
                                <p>Tambahkan username media sosial</p>
                                <p class="text-sm">Untuk melihat preview akun</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Danger Zone -->
                <div class="glassmorphism rounded-2xl p-6 border border-red-200">
                    <h3 class="text-lg font-bold text-red-800 mb-4">Zona Berbahaya</h3>

                    <div class="space-y-3">
                        <form action="{{ route('leader.profile.deactivate') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full text-red-700 border border-red-300 hover:bg-red-50 py-2 px-4 rounded-lg transition duration-300 text-sm"
                                onclick="return confirm('Apakah Anda yakin ingin menonaktifkan akun sementara?')">
                                <i class="fas fa-ban mr-2"></i>
                                Nonaktifkan Akun Sementara
                            </button>
                        </form>
                    </div>

                    <p class="text-red-600 text-xs mt-3">
                        Tindakan ini akan menonaktifkan akun Anda sementara.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Password Modal -->
    <div id="passwordModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-primary-900">Ubah Password</h3>
                <button onclick="closePasswordModal()" class="text-primary-600 hover:text-primary-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            @if ($errors->has('current_password') || $errors->has('password'))
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-600">Terdapat error dalam pengisian password</p>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('leader.profile.password') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-primary-700 text-sm font-medium mb-2">Password Saat Ini *</label>
                        <input type="password" name="current_password" 
                            class="w-full bg-white/70 border {{ $errors->has('current_password') ? 'border-red-300' : 'border-gray-300' }} rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        @error('current_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-primary-700 text-sm font-medium mb-2">Password Baru *</label>
                        <input type="password" name="password" 
                            class="w-full bg-white/70 border {{ $errors->has('password') ? 'border-red-300' : 'border-gray-300' }} rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-primary-700 text-sm font-medium mb-2">Konfirmasi Password Baru *</label>
                        <input type="password" name="password_confirmation" 
                            class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closePasswordModal()"
                        class="glassmorphism-dark text-primary-700 px-6 py-2 rounded-lg transition duration-300">
                        Batal
                    </button>
                    <button type="submit"
                        class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg transition duration-300">
                        Ubah Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openPasswordModal() {
            document.getElementById('passwordModal').classList.remove('hidden');
        }

        function closePasswordModal() {
            document.getElementById('passwordModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('passwordModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closePasswordModal();
            }
        });

        // Trigger file input when clicking change photo button
        document.getElementById('photoUpload').addEventListener('change', function () {
            if (this.files && this.files[0]) {
                document.getElementById('profileForm').submit();
            }
        });

        // Auto-hide success/error messages after 5 seconds
        setTimeout(function() {
            const messages = document.querySelectorAll('.bg-green-50, .bg-red-50');
            messages.forEach(message => {
                if (message.parentElement) {
                    message.style.transition = 'opacity 0.5s ease';
                    message.style.opacity = '0';
                    setTimeout(() => {
                        if (message.parentElement) {
                            message.parentElement.removeChild(message);
                        }
                    }, 500);
                }
            });
        }, 5000);
    </script>
@endsection