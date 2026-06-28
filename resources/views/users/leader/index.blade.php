@extends('layouts.dashboard')

@section('title', 'Leader Dashboard - SocialManager')
@section('page-title', 'Leader Dashboard')
@section('page-description', 'Kelola tim dan pantau performa konten')

@section('content')
<div class="space-y-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Team Members -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Total Team</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $totalTeamMembers }}/5</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
            <p class="text-primary-600 text-sm mt-2">
                @if($totalTeamMembers >= 5)
                    Slot penuh
                @else
                    {{ 5 - $totalTeamMembers }} slot tersedia
                @endif
            </p>
        </div>

        <!-- Total Tasks -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Total Tasks</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $totalTasks }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-tasks text-green-600 text-xl"></i>
                </div>
            </div>
            <p class="text-primary-600 text-sm mt-2">{{ $completedTasks }} selesai</p>
        </div>

        <!-- Total Content -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Total Content</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $totalKonten }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-file-video text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-2">
                <div class="flex justify-between text-sm text-primary-600">
                    <span>Uploaded: {{ $uploadedKonten }}</span>
                    <span>Scheduled: {{ $scheduledKonten }}</span>
                </div>
            </div>
        </div>

        <!-- Pending Tasks -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Pending Tasks</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $pendingTasks }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
            </div>
            <p class="text-primary-600 text-sm mt-2">Perlu perhatian</p>
        </div>
    </div>

    <!-- Recent Activities & Content -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Tasks -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-primary-900">Task Terbaru</h3>
                <a href="{{ route('leader.teams') }}" class="text-primary-600 hover:text-primary-500 text-sm">Lihat semua</a>
            </div>
            <div class="space-y-3">
                @forelse($recentTasks as $task)
                <div class="flex items-center justify-between p-3 bg-white/30 rounded-lg">
                    <div class="flex-1">
                        <p class="font-medium text-primary-900">{{ Str::limit($task->description, 50) }}</p>
                        <div class="flex items-center space-x-4 mt-1 text-sm text-primary-600">
                            <span class="flex items-center">
                                <i class="fas fa-user mr-1"></i>
                                {{ $task->team->user->name ?? 'N/A' }}
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-calendar mr-1"></i>
                                {{ $task->due_date->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full 
                        {{ $task->status === 'Done' ? 'bg-green-100 text-green-800' : 
                           ($task->status === 'In Progress' ? 'bg-blue-100 text-blue-800' : 
                           ($task->status === 'Missed' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                        {{ $task->status }}
                    </span>
                </div>
                @empty
                <div class="text-center py-4 text-primary-600">
                    <i class="fas fa-tasks text-2xl mb-2"></i>
                    <p>Belum ada task</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Content -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-primary-900">Konten Terbaru</h3>
                <a href="{{ route('leader.scheduler') }}" class="text-primary-600 hover:text-primary-500 text-sm">Lihat semua</a>
            </div>
            <div class="space-y-3">
                @forelse($recentKonten as $content)
                <div class="flex items-center justify-between p-3 bg-white/30 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center 
                            {{ $content->platform === 'tiktok' ? 'bg-black text-white' : 'bg-gradient-to-r from-purple-500 to-pink-500 text-white' }}">
                            <i class="fab fa-{{ $content->platform }}"></i>
                        </div>
                        <div>
                            <p class="font-medium text-primary-900">{{ Str::limit($content->title, 40) }}</p>
                            <p class="text-primary-600 text-sm">{{ $content->contentCategory->name ?? 'No Category' }}</p>
                        </div>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full 
                        {{ $content->status === 'uploaded' ? 'bg-green-100 text-green-800' : 
                           ($content->status === 'scheduled' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">
                        {{ $content->status }}
                    </span>
                </div>
                @empty
                <div class="text-center py-4 text-primary-600">
                    <i class="fas fa-file-video text-2xl mb-2"></i>
                    <p>Belum ada konten</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="glassmorphism rounded-2xl p-6">
        <h3 class="text-lg font-bold text-primary-900 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ route('leader.scheduler') }}" class="bg-white/50 hover:bg-white/70 p-4 rounded-lg text-center transition duration-300 border border-white/50">
                <i class="fas fa-calendar-plus text-primary-600 text-2xl mb-2"></i>
                <p class="font-medium text-primary-900">Schedule</p>
                <p class="text-primary-600 text-sm">Jadwalkan konten</p>
            </a>
            <a href="{{ route('leader.teams') }}" class="bg-white/50 hover:bg-white/70 p-4 rounded-lg text-center transition duration-300 border border-white/50">
                <i class="fas fa-user-plus text-primary-600 text-2xl mb-2"></i>
                <p class="font-medium text-primary-900">Add Team</p>
                <p class="text-primary-600 text-sm">Tambah anggota</p>
            </a>
            <a href="{{ route('leader.teams') }}" class="bg-white/50 hover:bg-white/70 p-4 rounded-lg text-center transition duration-300 border border-white/50">
                <i class="fas fa-tasks text-primary-600 text-2xl mb-2"></i>
                <p class="font-medium text-primary-900">Assign Task</p>
                <p class="text-primary-600 text-sm">Buat tugas baru</p>
            </a>
            <a href="{{ route('leader.profile') }}" class="bg-white/50 hover:bg-white/70 p-4 rounded-lg text-center transition duration-300 border border-white/50">
                <i class="fas fa-cog text-primary-600 text-2xl mb-2"></i>
                <p class="font-medium text-primary-900">Settings</p>
                <p class="text-primary-600 text-sm">Pengaturan akun</p>
            </a>
        </div>
    </div>
</div>
@endsection