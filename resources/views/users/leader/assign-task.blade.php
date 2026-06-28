@extends('layouts.dashboard')

@section('title', 'Assign Task - SocialManager')
@section('page-title', 'Assign Task')
@section('page-description', 'Assign task ke anggota tim')

@section('content')
<div class="space-y-6">
    <div class="glassmorphism rounded-2xl p-6">
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Terdapat {{ $errors->count() }} error dalam pengisian form</h3>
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

        <form action="{{ route('leader.tasks.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div>
                    <label class="block text-primary-700 text-sm font-medium mb-2">Team *</label>
                    <select name="team_id" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-2">
                        <option value="">Pilih Team</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}" {{ (old('team_id') == $team->id || request('team_id') == $team->id) ? 'selected' : '' }}>{{ $team->user->name }} - {{ $team->jobdesk }}</option>
                        @endforeach
                    </select>
                    @error('team_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-primary-700 text-sm font-medium mb-2">Due Date *</label>
                    <input type="date" name="due_date" value="{{ old('due_date') }}" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-2">
                    @error('due_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-primary-700 text-sm font-medium mb-2">Deskripsi Task *</label>
                    <textarea name="description" rows="4" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-2" placeholder="Deskripsi tugas...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-primary-700 text-sm font-medium mb-2">Konten (opsional)</label>
                    <select name="content_id" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-2">
                        <option value="">Tidak terkait</option>
                        @foreach($contents as $contentItem)
                            <option value="{{ $contentItem->id }}" {{ old('content_id') == $contentItem->id ? 'selected' : '' }}>{{ $contentItem->title }} ({{ ucfirst($contentItem->platform) }})</option>
                        @endforeach
                    </select>
                    @error('content_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-primary-700 text-sm font-medium mb-2">Status *</label>
                    <select name="status" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-2">
                        <option value="To Do" {{ old('status') == 'To Do' ? 'selected' : '' }}>To Do</option>
                        <option value="In Progress" {{ old('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="Done" {{ old('status') == 'Done' ? 'selected' : '' }}>Done</option>
                        <option value="Missed" {{ old('status') == 'Missed' ? 'selected' : '' }}>Missed</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <a href="{{ route('leader.teams') }}" class="mr-3 glassmorphism-dark px-4 py-2 rounded-lg">Batal</a>
                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
