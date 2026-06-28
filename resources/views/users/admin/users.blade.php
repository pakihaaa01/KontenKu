@extends('layouts.dashboard')

@section('title', 'Manajemen User - SocialManager')
@section('page-title', 'Manajemen User')
@section('page-description', 'Kelola user account dan status aktivasi')

@section('content')
<div class="space-y-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Leaders -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Total Leaders</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $users->where('role', 'leader')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-tie text-blue-600 text-xl"></i>
                </div>
            </div>
            <p class="text-primary-600 text-sm mt-2">Content creators</p>
        </div>

        <!-- Total Teams -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Total Teams</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $users->where('role', 'team')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
            </div>
            <p class="text-primary-600 text-sm mt-2">Team members</p>
        </div>

        <!-- Active Users -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Active Users</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $users->where('is_active', true)->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-check text-purple-600 text-xl"></i>
                </div>
            </div>
            <p class="text-primary-600 text-sm mt-2">
                {{ $users->count() > 0 ? number_format(($users->where('is_active', true)->count() / $users->count()) * 100, 1) : 0 }}% aktif
            </p>
        </div>
    </div>

    <!-- Users Table -->
    <div class="glassmorphism rounded-2xl p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-primary-900">Daftar User</h3>
            <a href="{{ route('admin.index') }}" class="text-primary-600 hover:text-primary-500 text-sm">Kembali ke Dashboard</a>
        </div>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-white/20">
                <thead>
                    <tr class="bg-white/20">
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-600 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-600 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-600 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-600 uppercase tracking-wider">Tanggal Daftar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-primary-600 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white/10 divide-y divide-white/20">
                    @forelse($users as $user)
                    <tr class="hover:bg-white/20 transition duration-300">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    @if($user->photo_profile)
                                        <img class="h-10 w-10 rounded-full" src="{{ asset('storage/' . $user->photo_profile) }}" alt="">
                                    @else
                                        <div class="h-10 w-10 rounded-full bg-primary-200 flex items-center justify-center">
                                            <span class="text-sm font-medium text-primary-700">{{ substr($user->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-primary-900">{{ $user->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-primary-700">{{ $user->email }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : 
                                   ($user->role === 'leader' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-primary-700">
                            {{ $user->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            @if($user->id !== auth()->id())
                                <button onclick="showToggleUserModal({{ $user->id }}, '{{ $user->name }}', {{ $user->is_active ? 'true' : 'false' }})" 
                                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-lg text-white transition duration-300
                                    {{ $user->is_active ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }}">
                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            @else
                                <span class="text-sm text-primary-500 italic">Cannot modify own account</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-sm text-primary-600">
                            <i class="fas fa-users text-2xl mb-2"></i>
                            <p>Belum ada user yang terdaftar</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Toggle User Status Confirmation Modal -->
<div id="toggleUserModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-orange-100">
                <i class="fas fa-user-cog text-orange-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-4 mb-2">Konfirmasi Ubah Status User</h3>
            <p class="text-sm text-gray-500 mb-6">
                Apakah Anda yakin ingin <span id="userActionText" class="font-semibold text-gray-900"></span> user <span id="toggleUserName" class="font-semibold text-gray-900"></span>?
                <br><span class="text-orange-600 font-medium">Status user akan berubah setelah konfirmasi.</span>
            </p>
            <div class="flex justify-center space-x-3">
                <button type="button" onclick="closeToggleUserModal()" class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md hover:bg-gray-400 transition duration-300">
                    Batal
                </button>
                <button type="button" onclick="confirmToggleUser()" class="px-4 py-2 bg-orange-600 text-white text-base font-medium rounded-md hover:bg-orange-700 transition duration-300">
                    <i class="fas fa-sync mr-2"></i>Ubah Status
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Global variable to store the user data to be toggled
    let userToToggle = null;

    function showToggleUserModal(userId, userName, currentStatus) {
        userToToggle = {
            id: userId,
            name: userName,
            currentStatus: currentStatus
        };
        
        // Set dynamic action text
        const actionText = currentStatus ? 'menonaktifkan' : 'mengaktifkan';
        const userActionText = document.getElementById('userActionText');
        const toggleUserName = document.getElementById('toggleUserName');
        
        userActionText.textContent = actionText;
        toggleUserName.textContent = userName;
        
        document.getElementById('toggleUserModal').classList.remove('hidden');
    }

    function closeToggleUserModal() {
        document.getElementById('toggleUserModal').classList.add('hidden');
        userToToggle = null;
    }

    function confirmToggleUser() {
        if (!userToToggle) {
            showMessage('Terjadi kesalahan: Data user tidak ditemukan', 'error');
            return;
        }

        // Show loading state on confirm button
        const confirmButton = document.querySelector('#toggleUserModal button:last-child');
        const originalText = confirmButton.innerHTML;
        confirmButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengubah Status...';
        confirmButton.disabled = true;

        fetch(`/admin/users/${userToToggle.id}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            // Reset button state
            confirmButton.innerHTML = originalText;
            confirmButton.disabled = false;
            
            if (data.success) {
                closeToggleUserModal();
                showMessage(data.message, 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showMessage(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('Terjadi kesalahan saat mengubah status user', 'error');
            
            // Reset button state on error
            confirmButton.innerHTML = originalText;
            confirmButton.disabled = false;
        });
    }

    function showMessage(message, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `fixed top-4 right-4 p-4 rounded-lg text-white z-50 transition duration-300 ${
            type === 'success' ? 'bg-green-600' : 'bg-red-600'
        }`;
        messageDiv.textContent = message;
        
        document.body.appendChild(messageDiv);
        
        setTimeout(() => {
            messageDiv.remove();
        }, 3000);
    }

    // Close modal when clicking outside
    document.getElementById('toggleUserModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeToggleUserModal();
        }
    });
</script>
@endsection

