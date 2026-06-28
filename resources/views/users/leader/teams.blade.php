@extends('layouts.dashboard')

@section('title', 'Team & Task - SocialManager')
@section('page-title', 'Team & Task')
@section('page-description', 'Kelola tim dan assign tugas')

@section('content')
    <div class="space-y-6">
        <!-- Global Error & Success Messages -->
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

        <!-- Team Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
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
                    <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-spinner text-yellow-600 text-xl"></i>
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

        <!-- Team Members Section -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-primary-900">Anggota Tim</h3>
                <a href="{{ route('leader.teams.add') }}"
                    class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg transition duration-300 flex items-center space-x-2">
                    <i class="fas fa-user-plus"></i>
                    <span>Tambah Team</span>
                </a>
            </div>

            @if($teams->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($teams as $team)
                        <div class="bg-white/30 rounded-xl p-4 border border-white/50 hover:bg-white/50 transition duration-300">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-primary-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-primary-900">{{ $team->user->name }}</p>
                                        <p class="text-sm text-primary-600">{{ $team->jobdesk }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-2 text-sm text-primary-700 mb-3">
                                <p class="flex items-center">
                                    <i class="fas fa-envelope mr-2 w-4"></i>
                                    {{ $team->user->email }}
                                </p>
                                <p class="flex items-center">
                                    <i class="fas fa-key mr-2 w-4"></i>
                                    Password: {{ $team->readable_password }}
                                </p>
                                <div class="flex justify-between text-xs">
                                    <span>Tasks: {{ $team->tasks_count ?? 0 }}</span>
                                    <span>Completed: {{ $team->completed_tasks_count ?? 0 }}</span>
                                </div>
                            </div>

                            <div class="flex space-x-2">
                                <a href="{{ route('leader.tasks.assign', ['team_id' => $team->id]) }}"
                                    class="flex-1 bg-primary-600 hover:bg-primary-700 text-white py-2 px-3 rounded-lg text-sm transition duration-300">
                                    <i class="fas fa-tasks mr-1"></i>
                                    Assign Task
                                </a>
                                <form action="{{ route('leader.teams.delete', $team->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-8 h-8 flex items-center justify-center text-red-600 hover:text-red-700 transition duration-300"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus team member ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-primary-600">
                    <i class="fas fa-users text-4xl mb-4"></i>
                    <p class="text-lg">Belum ada anggota team</p>
                    <p class="text-sm">Tambahkan anggota team untuk mulai berkolaborasi</p>
                </div>
            @endif
        </div>

        <!-- Task Management Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Task List -->
            <div class="glassmorphism rounded-2xl p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-primary-900">Daftar Task</h3>
                    <a href="{{ route('leader.tasks.assign') }}"
                        class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg transition duration-300 flex items-center space-x-2">
                        <i class="fas fa-plus"></i>
                        <span>Task Baru</span>
                    </a>
                </div>

                @if($tasks->count() > 0)
                    <div class="space-y-3">
                        @foreach($tasks as $task)
                                <div
                                    class="flex items-center justify-between p-3 bg-white/30 rounded-lg border border-white/50 hover:bg-white/50 transition duration-300">
                                    <div class="flex-1">
                                        <p class="font-medium text-primary-900">{{ Str::limit($task->description, 60) }}</p>
                                        <div class="flex items-center space-x-4 mt-1 text-sm text-primary-600">
                                            <span class="flex items-center">
                                                <i class="fas fa-user mr-1"></i>
                                                {{ $task->team->user->name }}
                                            </span>
                                            <span class="flex items-center">
                                                <i class="fas fa-calendar mr-1"></i>
                                                {{ $task->due_date->format('d M Y') }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="flex items-center space-x-3">
                                        <span
                                            class="px-2 py-1 text-xs rounded-full 
                                                            {{ $task->status === 'Done' ? 'bg-green-100 text-green-800' :
                            ($task->status === 'In Progress' ? 'bg-blue-100 text-blue-800' :
                                ($task->status === 'Missed' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                                            {{ $task->status }}
                                        </span>

                                        @if($task->content)
                                            <div class="text-xs text-primary-600 mr-4">Terkait: <a href="{{ route('leader.scheduler') }}" class="underline">{{ Str::limit($task->content->title, 40) }}</a></div>
                                        @endif

                                        <form action="{{ route('leader.tasks.delete', $task->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-8 h-8 flex items-center justify-center text-red-600 hover:text-red-700 transition duration-300"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus task ini?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-primary-600">
                        <i class="fas fa-tasks text-4xl mb-4"></i>
                        <p class="text-lg">Belum ada task</p>
                        <p class="text-sm">Buat task pertama untuk team Anda</p>
                    </div>
                @endif
            </div>

            <!-- Task Progress -->
            <div class="glassmorphism rounded-2xl p-6">
                <h3 class="text-lg font-bold text-primary-900 mb-4">Progress Tim</h3>

                @if($teams->count() > 0)
                    <div class="space-y-4">
                        @foreach($teams as $team)
                            @php
                                $teamTasks = $tasks->where('team_id', $team->id);
                                $completed = $teamTasks->where('status', 'Done')->count();
                                $total = $teamTasks->count();
                                $progress = $total > 0 ? ($completed / $total) * 100 : 0;
                            @endphp
                            <div class="space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="font-medium text-primary-900">{{ $team->user->name }}</span>
                                    <span class="text-primary-600">{{ $completed }}/{{ $total }} task</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-600 h-2 rounded-full transition-all duration-500"
                                        style="width: {{ $progress }}%"></div>
                                </div>
                                <div class="flex justify-between text-xs text-primary-600">
                                    <span>{{ $team->jobdesk }}</span>
                                    <span>{{ round($progress) }}%</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Quick Stats -->
                    <div class="mt-6 pt-6 border-t border-white/20">
                        <h4 class="font-semibold text-primary-900 mb-3">Statistik Cepat</h4>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div class="text-center p-3 bg-white/30 rounded-lg">
                                @php
                                    $totalTasksCount = $tasks->count();
                                    $completionRate = $totalTasksCount > 0 ? ($completedTasks / $totalTasksCount) * 100 : 0;
                                @endphp
                                <p class="text-2xl font-bold text-primary-900">{{ round($completionRate) }}%</p>
                                <p class="text-primary-600">Completion Rate</p>
                            </div>
                            <div class="text-center p-3 bg-white/30 rounded-lg">
                                <p class="text-2xl font-bold text-primary-900">{{ $inProgressTasks }}</p>
                                <p class="text-primary-600">In Progress</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-8 text-primary-600">
                        <i class="fas fa-chart-bar text-4xl mb-4"></i>
                        <p class="text-lg">Data tidak tersedia</p>
                        <p class="text-sm">Tambahkan team member untuk melihat progress</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Task modal removed: replaced by separate Assign Task page at leader.tasks.assign -->

    <script>
        function openTeamModal() {
            // Load available users via AJAX
            fetch("{{ route('leader.api.available-team-users') }}")
                .then(response => response.json())
                .then(users => {
                    const select = document.querySelector('select[name="user_id"]');
                    select.innerHTML = '<option value="">Pilih User</option>';
                    users.forEach(user => {
                        const option = document.createElement('option');
                        option.value = user.id;
                        option.textContent = `${user.name} (${user.email})`;
                        // Preserve old value if exists
                        if ("{{ old('user_id') }}" == user.id) {
                            option.selected = true;
                        }
                        select.appendChild(option);
                    });
                });

            document.getElementById('teamModal').classList.remove('hidden');
        }

        function closeTeamModal() {
            document.getElementById('teamModal').classList.add('hidden');
        }

        // Close modals when clicking outside
        document.getElementById('teamModal').addEventListener('click', function (e) {
            if (e.target === this) closeTeamModal();
        });

        // Auto-hide success/error messages after 5 seconds
        setTimeout(function () {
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