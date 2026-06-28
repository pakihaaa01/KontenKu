@extends('layouts.dashboard')

@section('title', 'Daftar Task - SocialManager')
@section('page-title', 'Daftar Task')
@section('page-description', 'Kelola semua task yang ditugaskan kepada Anda')

@section('content')
<div class="space-y-6">
    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">To Do</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $todoTasks }}</p>
                </div>
                <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-list text-gray-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">In Progress</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $inProgressTasks }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-spinner text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-600 text-sm font-medium">Completed</p>
                    <p class="text-3xl font-bold text-primary-900">{{ $completedTasks }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="glassmorphism rounded-2xl p-6">
        <form action="{{ route('team.tasks') }}" method="GET" class="flex flex-col md:flex-row md:items-center space-y-4 md:space-y-0 md:space-x-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-primary-700 mb-1">Status</label>
                <select name="status" onchange="this.form.submit()" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <option value="all" {{ $status == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="To Do" {{ $status == 'To Do' ? 'selected' : '' }}>To Do</option>
                    <option value="In Progress" {{ $status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="Done" {{ $status == 'Done' ? 'selected' : '' }}>Done</option>
                    <option value="Missed" {{ $status == 'Missed' ? 'selected' : '' }}>Missed</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Task List -->
    <div class="glassmorphism rounded-2xl p-6">
        <h3 class="text-lg font-bold text-primary-900 mb-6">Daftar Task</h3>

        @if($tasks->count() > 0)
            <div class="space-y-4">
                @foreach($tasks as $task)
                    <div class="flex items-center justify-between p-4 bg-white/30 rounded-xl border border-white/50 hover:bg-white/50 transition duration-300">
                        <div class="flex-1">
                            <h4 class="font-semibold text-primary-900">{{ $task->description }}</h4>
                            <div class="flex items-center space-x-4 mt-2 text-sm text-primary-600">
                                <span class="flex items-center">
                                    <i class="fas fa-calendar mr-2"></i>
                                    Due: {{ $task->due_date->format('d M Y') }}
                                </span>
                                @if($task->created_at)
                                <span class="flex items-center">
                                    <i class="fas fa-clock mr-2"></i>
                                    Created: {{ $task->created_at->format('d M Y') }}
                                </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-4">
                            <span class="px-3 py-1 text-sm rounded-full 
                                {{ $task->status === 'Done' ? 'bg-green-100 text-green-800' : 
                                   ($task->status === 'In Progress' ? 'bg-blue-100 text-blue-800' : 
                                   ($task->status === 'Missed' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                                {{ $task->status }}
                            </span>
                            
                            <!-- Team actions could go here, e.g. change status -->
                            <!-- Usually team can update status -->
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-tasks text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-lg font-medium text-primary-900">Belum ada task</h3>
                <p class="text-primary-600">Tidak ada task yang ditemukan dengan filter ini.</p>
            </div>
        @endif
    </div>
</div>
@endsection
