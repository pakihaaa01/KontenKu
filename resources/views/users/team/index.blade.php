@extends('layouts.dashboard')

@section('title', 'Team Dashboard - SocialManager')
@section('page-title', 'Team Dashboard')
@section('page-description', 'Kelola task dan buat konten kreatif')

@section('content')
<div class="space-y-6">
    @php
        // Use the team-specific data passed from the controller
        $user = auth()->user();
        $recentTasks = $recentTasks ?? collect();
        $recentContent = $recentContent ?? collect();
        
        // Calculate upcoming schedules from recent content that has schedules
        $upcoming = collect();
        foreach ($recentContent as $content) {
            if ($content->schedules && count($content->schedules) > 0) {
                foreach ($content->schedules as $schedule) {
                    if ($schedule->schedule_time && $schedule->schedule_time >= now()) {
                        $upcoming->push($schedule);
                    }
                }
            }
        }
        $upcoming = $upcoming->sortBy('schedule_time')->take(4);
    @endphp
    <!-- Task Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Task -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Total Task</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $totalTasks ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-tasks text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- To Do -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">To Do</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $todoTasks ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- In Progress -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">In Progress</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $inProgressTasks ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-spinner text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Done -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Done</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $completedTasks ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Content -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Total Konten</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $totalContent ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-file-alt text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Draft Content -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Draft</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $draftContent ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-edit text-gray-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Scheduled Content -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Terjadwal</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $scheduledContent ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-check text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Content & Task Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Upcoming Schedule -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-primary-900">Jadwal Terdekat</h3>
                <a href="{{ route('team.scheduler') }}" class="text-primary-600 hover:text-primary-500 text-sm">Lihat semua</a>
            </div>
            <div class="space-y-4">
                @forelse($upcoming as $s)
                <div class="flex items-center justify-between p-3 bg-white/30 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center {{ strtolower($s->content->platform ?? '') == 'tiktok' ? 'bg-black text-white' : 'bg-gradient-to-r from-purple-500 to-pink-500 text-white' }}">
                            <i class="fab fa-{{ strtolower($s->content->platform ?? '') }}"></i>
                        </div>
                        <div>
                            <p class="font-medium text-primary-900">{{ $s->content->title ?? '—' }}</p>
                            <p class="text-primary-600 text-sm">{{ $s->schedule_time->diffForHumans() }}</p>
                        </div>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full {{ $s->status == 'scheduled' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ $s->status == 'scheduled' ? 'Terjadwal' : ucfirst($s->status) }}
                    </span>
                </div>
                @empty
                <p class="text-sm text-primary-600">Tidak ada jadwal terdekat.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Tasks -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-primary-900">Task Terbaru</h3>
                <a href="{{ route('team.tasks') }}" class="text-primary-600 hover:text-primary-500 text-sm">Lihat semua</a>
            </div>
            <div class="space-y-4">
                @forelse($recentTasks as $task)
                <div class="flex items-center justify-between p-3 bg-white/30 rounded-lg">
                    <div class="flex-1">
                        <p class="font-medium text-primary-900">{{ $task->description }}</p>
                        <div class="flex items-center space-x-4 mt-1">
                            <span class="text-primary-600 text-sm">Deadline: {{ $task->due_date ? $task->due_date->diffForHumans() : '—' }}</span>
                            @php
                                $priority = $task->priority ?? 'medium';
                            @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $priority == 'high' ? 'bg-red-100 text-red-800' : ($priority == 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                {{ $priority == 'high' ? 'Tinggi' : ($priority == 'medium' ? 'Sedang' : 'Rendah') }}
                            </span>
                        </div>
                    </div>
                    @php
                        $status = $task->status;
                    @endphp
                    <span class="px-2 py-1 text-xs rounded-full {{ $status == 'Done' ? 'bg-green-100 text-green-800' : ($status == 'In Progress' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                        {{ $status == 'Done' ? 'Selesai' : ($status == 'In Progress' ? 'Progress' : 'To Do') }}
                    </span>
                </div>
                @empty
                <p class="text-sm text-primary-600">Tidak ada task terbaru.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Content -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-primary-900">Konten Terbaru</h3>
                <a href="{{ route('team.scheduler') }}" class="text-primary-600 hover:text-primary-500 text-sm">Lihat semua</a>
            </div>
            <div class="space-y-4">
                @forelse($recentContent->take(4) as $content)
                <div class="flex items-center justify-between p-3 bg-white/30 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center {{ strtolower($content->platform ?? '') == 'tiktok' ? 'bg-black text-white' : 'bg-gradient-to-r from-purple-500 to-pink-500 text-white' }}">
                            <i class="fab fa-{{ strtolower($content->platform ?? '') }}"></i>
                        </div>
                        <div>
                            <p class="font-medium text-primary-900">{{ mb_strimwidth($content->title, 0, 25, '...') }}</p>
                            <div class="flex items-center space-x-2 mt-1">
                                <span class="text-primary-600 text-xs">{{ $content->created_at->diffForHumans() }}</span>
                                @if($content->contentCategory)
                                <span class="px-1.5 py-0.5 text-xs rounded-full bg-blue-100 text-blue-800">
                                    {{ mb_strimwidth($content->contentCategory->name, 0, 10, '...') }}
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @php
                        $contentStatus = $content->status;
                    @endphp
                    <span class="px-2 py-1 text-xs rounded-full {{ $contentStatus == 'uploaded' ? 'bg-green-100 text-green-800' : ($contentStatus == 'scheduled' ? 'bg-orange-100 text-orange-800' : 'bg-gray-100 text-gray-800') }}">
                        {{ $contentStatus == 'uploaded' ? 'Uploaded' : ($contentStatus == 'scheduled' ? 'Terjadwal' : 'Draft') }}
                    </span>
                </div>
                @empty
                <p class="text-sm text-primary-600">Tidak ada konten terbaru.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="glassmorphism rounded-2xl p-6">
        <h3 class="text-lg font-bold text-primary-900 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ route('team.tasks') }}" class="bg-white/50 hover:bg-white/70 p-4 rounded-lg text-center transition duration-300 border border-white/50">
                <i class="fas fa-tasks text-primary-600 text-2xl mb-2"></i>
                <p class="font-medium text-primary-900">My Tasks</p>
                <p class="text-primary-600 text-sm">Lihat task</p>
            </a>
            <a href="{{ route('team.scheduler') }}" class="bg-white/50 hover:bg-white/70 p-4 rounded-lg text-center transition duration-300 border border-white/50">
                <i class="fas fa-calendar-plus text-primary-600 text-2xl mb-2"></i>
                <p class="font-medium text-primary-900">Schedule</p>
                <p class="text-primary-600 text-sm">Jadwalkan konten</p>
            </a>
            <a href="{{ route('team.generator') }}" class="bg-white/50 hover:bg-white/70 p-4 rounded-lg text-center transition duration-300 border border-white/50">
                <i class="fas fa-robot text-primary-600 text-2xl mb-2"></i>
                <p class="font-medium text-primary-900">Generator</p>
                <p class="text-primary-600 text-sm">Buat ide konten</p>
            </a>
            <a href="{{ route('team.profile') }}" class="bg-white/50 hover:bg-white/70 p-4 rounded-lg text-center transition duration-300 border border-white/50">
                <i class="fas fa-user text-primary-600 text-2xl mb-2"></i>
                <p class="font-medium text-primary-900">Profile</p>
                <p class="text-primary-600 text-sm">Pengaturan akun</p>
            </a>
        </div>
    </div>
</div>
@endsection