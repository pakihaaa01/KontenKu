@extends('layouts.dashboard')

@section('title', 'Admin Dashboard - SocialManager')
@section('page-title', 'Admin Dashboard')
@section('page-description', 'Kelola sistem dan pantau performa platform')

@section('content')
<div class="space-y-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Total Users</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $stats['total_users'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
            <p class="text-primary-600 text-sm mt-2">{{ $stats['active_users'] }} aktif</p>
        </div>

        <!-- Active Users -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Active Users</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $stats['active_users'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-check text-green-600 text-xl"></i>
                </div>
            </div>
            <p class="text-primary-600 text-sm mt-2">
                {{ $stats['total_users'] > 0 ? number_format(($stats['active_users'] / $stats['total_users']) * 100, 1) : 0 }}% aktif
            </p>
        </div>

        <!-- Content Creators -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Content Creators</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $stats['total_leaders'] }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-pen-nib text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-2">
                <div class="flex justify-between text-sm text-primary-600">
                    <span>Leaders: {{ $stats['total_leaders'] }}</span>
                    <span>Teams: {{ $stats['total_teams'] }}</span>
                </div>
            </div>
        </div>

        <!-- System Health -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">System Health</p>
                    <p class="text-3xl font-bold text-primary-900">98%</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-heartbeat text-yellow-600 text-xl"></i>
                </div>
            </div>
            <p class="text-primary-600 text-sm mt-2">Status sistem</p>
        </div>
    </div>

    <!-- Recent Activities & Content -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent User Registrations -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-primary-900">System Overview</h3>
                <a href="{{ route('admin.users') }}" class="text-primary-600 hover:text-primary-500 text-sm">Lihat semua</a>
            </div>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-white/30 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-primary-900">Total Users</p>
                            <p class="text-primary-600 text-sm">{{ $stats['total_users'] }} users</p>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-blue-600">{{ $stats['total_users'] }}</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-white/30 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-check text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-primary-900">Active Users</p>
                            <p class="text-primary-600 text-sm">{{ $stats['active_users'] }} users</p>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-green-600">{{ $stats['active_users'] }}</span>
                </div>

                <div class="flex items-center justify-between p-3 bg-white/30 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-pen-nib text-purple-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-primary-900">Content Creators</p>
                            <p class="text-primary-600 text-sm">{{ $stats['total_leaders'] }} leaders</p>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-purple-600">{{ $stats['total_leaders'] }}</span>
                </div>
            </div>
        </div>

        <!-- System Statistics -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-primary-900">Content Statistics</h3>
                <a href="#" onclick="showSystemInfo()" class="text-primary-600 hover:text-primary-500 text-sm">Detail</a>
            </div>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-white/30 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tags text-purple-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-primary-900">Total Categories</p>
                            <p class="text-primary-600 text-sm">{{ $stats['total_categories'] }} kategori</p>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-purple-600">{{ $stats['total_categories'] }}</span>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-white/30 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-layer-group text-indigo-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-primary-900">Total Niches</p>
                            <p class="text-primary-600 text-sm">{{ $stats['total_niches'] }} niche</p>
                        </div>
                    </div>
                    <span class="text-2xl font-bold text-indigo-600">{{ $stats['total_niches'] }}</span>
                </div>

                <div class="flex items-center justify-between p-3 bg-white/30 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-server text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-primary-900">Server Status</p>
                            <p class="text-primary-600 text-sm">Semua layanan aktif</p>
                        </div>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                        Online
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="glassmorphism rounded-2xl p-6">
        <h3 class="text-lg font-bold text-primary-900 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.users') }}" class="bg-white/50 hover:bg-white/70 p-4 rounded-lg text-center transition duration-300 border border-white/50">
                <i class="fas fa-users text-primary-600 text-2xl mb-2"></i>
                <p class="font-medium text-primary-900">Manage Users</p>
                <p class="text-primary-600 text-sm">Kelola user account</p>
            </a>
            <a href="{{ route('admin.categories') }}" class="bg-white/50 hover:bg-white/70 p-4 rounded-lg text-center transition duration-300 border border-white/50">
                <i class="fas fa-tags text-primary-600 text-2xl mb-2"></i>
                <p class="font-medium text-primary-900">Manage Categories</p>
                <p class="text-primary-600 text-sm">Kelola kategori konten</p>
            </a>
            <a href="{{ route('admin.niches') }}" class="bg-white/50 hover:bg-white/70 p-4 rounded-lg text-center transition duration-300 border border-white/50">
                <i class="fas fa-layer-group text-primary-600 text-2xl mb-2"></i>
                <p class="font-medium text-primary-900">Manage Niches</p>
                <p class="text-primary-600 text-sm">Kelola niche akun</p>
            </a>
            <a href="#" onclick="showSystemInfo()" class="bg-white/50 hover:bg-white/70 p-4 rounded-lg text-center transition duration-300 border border-white/50">
                <i class="fas fa-cog text-primary-600 text-2xl mb-2"></i>
                <p class="font-medium text-primary-900">System Settings</p>
                <p class="text-primary-600 text-sm">Pengaturan sistem</p>
            </a>
        </div>
    </div>
</div>

<script>
function showSystemInfo() {
    alert('System Information:\n\n' +
          'Total Users: {{ $stats["total_users"] }}\n' +
          'Active Users: {{ $stats["active_users"] }}\n' +
          'Total Categories: {{ $stats["total_categories"] }}\n' +
          'Total Niches: {{ $stats["total_niches"] }}\n' +
          'Leaders: {{ $stats["total_leaders"] }}\n' +
          'Team Members: {{ $stats["total_teams"] }}\n\n' +
          'All systems operational!');
}
</script>
@endsection

