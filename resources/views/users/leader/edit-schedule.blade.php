@extends('layouts.dashboard')

@section('title', 'Edit Schedule Content - SocialManager')
@section('page-title', 'Edit Schedule Content')
@section('page-description', 'Edit jadwal konten Anda')

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('leader.scheduler') }}" class="inline-flex items-center text-primary-600 hover:text-primary-500 transition duration-300">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Scheduler
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Section -->
        <div class="lg:col-span-2">
            <div class="glassmorphism rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-primary-900">Edit Jadwal Konten</h3>
                    
                    <form action="{{ route('leader.scheduler.delete', $content->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus konten ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium flex items-center">
                            <i class="fas fa-trash-alt mr-2"></i>
                            Hapus Konten
                        </button>
                    </form>
                </div>

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                <form action="{{ route('leader.scheduler.update', $content->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Step 1: Informasi Konten -->
                    <div class="mb-8">
                        <div class="flex items-center mb-6">
                            <div class="w-8 h-8 bg-primary-600 rounded-full flex items-center justify-center text-white font-bold mr-3">1</div>
                            <h4 class="text-md font-semibold text-primary-800">Informasi Konten</h4>
                        </div>

                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Platform -->
                                <div>
                                    <label class="block text-primary-700 text-sm font-medium mb-2">Platform <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <select name="platform" required class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 appearance-none @error('platform') border-red-500 @enderror">
                                            <option value="tiktok" {{ (old('platform') ?? $content->platform) == 'tiktok' ? 'selected' : '' }}>TikTok</option>
                                            <option value="instagram" {{ (old('platform') ?? $content->platform) == 'instagram' ? 'selected' : '' }}>Instagram</option>
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                                            <i class="fas fa-chevron-down text-xs"></i>
                                        </div>
                                    </div>
                                    @error('platform') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <!-- Category -->
                                <div>
                                    <label class="block text-primary-700 text-sm font-medium mb-2">Kategori <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <select name="content_category_id" required class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 appearance-none @error('content_category_id') border-red-500 @enderror">
                                            <option value="">Pilih Kategori</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ (old('content_category_id') ?? $content->content_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                                            <i class="fas fa-chevron-down text-xs"></i>
                                        </div>
                                    </div>
                                    @error('content_category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <!-- Title -->
                            <div>
                                <label class="block text-primary-700 text-sm font-medium mb-2">Judul Konten <span class="text-red-500">*</span></label>
                                <input type="text" name="title" value="{{ old('title') ?? $content->title }}" required class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('title') border-red-500 @enderror" placeholder="Contoh: Tutorial Masak Nasi Goreng">
                                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-primary-700 text-sm font-medium mb-2">Deskripsi (Caption)</label>
                                <textarea name="short_description" rows="4" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('short_description') border-red-500 @enderror" placeholder="Tulis caption konten di sini...">{{ old('short_description') ?? $content->short_description }}</textarea>
                                @error('short_description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Hashtags -->
                                <div>
                                    <label class="block text-primary-700 text-sm font-medium mb-2">Hashtags</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-hashtag text-gray-400"></i>
                                        </div>
                                        @php
                                            $hashtagsValue = $content->hashtags ? implode(', ', json_decode($content->hashtags, true) ?? []) : '';
                                        @endphp
                                        <input type="text" name="hashtags" value="{{ old('hashtags') ?? $hashtagsValue }}" class="w-full pl-10 bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('hashtags') border-red-500 @enderror" placeholder="food, cooking (pisahkan koma)">
                                    </div>
                                    @error('hashtags') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                
                                <!-- Task Link -->
                                <div>
                                    <label class="block text-primary-700 text-sm font-medium mb-2">Link Task (Optional)</label>
                                    <div class="relative">
                                        <select name="task_id" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 appearance-none @error('task_id') border-red-500 @enderror">
                                            <option value="">Pilih Task</option>
                                            @foreach($tasks as $task)
                                                <option value="{{ $task->id }}" {{ (old('task_id') ?? $content->task_id) == $task->id ? 'selected' : '' }}>{{ $task->title }} ({{ \Carbon\Carbon::parse($task->due_date)->format('d M') }})</option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                                            <i class="fas fa-chevron-down text-xs"></i>
                                        </div>
                                    </div>
                                    @error('task_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    <p class="text-xs text-primary-600 mt-1">Hubungkan konten ini dengan tugas yang ada.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Media & Jadwal -->
                    <div class="mb-8">
                        <div class="flex items-center mb-6">
                            <div class="w-8 h-8 bg-primary-600 rounded-full flex items-center justify-center text-white font-bold mr-3">2</div>
                            <h4 class="text-md font-semibold text-primary-800">Media & Jadwal</h4>
                        </div>

                        <div class="space-y-6">
                            <!-- File Uploads -->
                            <!-- Existing Thumbnail Preview -->
                            @if($content->thumbnail)
                                <div class="mb-2">
                                    <label class="block text-sm font-medium text-primary-700 mb-1">Thumbnail Saat Ini:</label>
                                    <img src="{{ Storage::url($content->thumbnail) }}" alt="Thumbnail" class="h-24 w-auto rounded-lg object-cover">
                                </div>
                            @endif

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <div class="group border-2 border-dashed border-gray-300 hover:border-blue-400 bg-white/50 hover:bg-blue-50/50 rounded-xl p-6 flex flex-col items-center justify-center text-center transition-all duration-300 cursor-pointer" onclick="document.getElementById('content_media').click()">
                                        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-300">
                                            <i class="fas fa-cloud-upload-alt text-xl"></i>
                                        </div>
                                        <label class="block text-sm font-medium text-primary-700 mb-1 cursor-pointer">Update Konten (Image/Video)</label>
                                        <input type="file" id="content_media" name="content_media[]" multiple accept="image/*,video/*" class="hidden">
                                        <p class="text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah (Max 100MB).</p>
                                        <p id="file-count" class="text-xs text-blue-600 font-medium mt-2 hidden">0 file dipilih</p>
                                    </div>
                                    @error('content_media') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    @error('content_media.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                                    <!-- Media Preview Container -->
                                    <div id="media-preview" class="grid grid-cols-2 gap-2 mt-4 hidden"></div>
                                </div>

                                <div>
                                    <div class="group border-2 border-dashed border-gray-300 hover:border-purple-400 bg-white/50 hover:bg-purple-50/50 rounded-xl p-6 flex flex-col items-center justify-center text-center transition-all duration-300 cursor-pointer" onclick="document.getElementById('thumbnail').click()">
                                        <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-300">
                                            <i class="fas fa-image text-xl"></i>
                                        </div>
                                        <label class="block text-sm font-medium text-primary-700 mb-1 cursor-pointer">Update Thumbnail</label>
                                        <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="hidden">
                                        <p class="text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah (Max 10MB).</p>
                                        <p id="thumbnail-name" class="text-xs text-purple-600 font-medium mt-2 hidden"></p>
                                    </div>
                                    @error('thumbnail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                                    <!-- Thumbnail Preview -->
                                    <div id="thumbnail-preview" class="mt-4 hidden">
                                        <img src="" alt="Thumbnail Preview" class="w-full h-32 object-cover rounded-lg border border-gray-200">
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <!-- Status -->
                                <div>
                                    <label class="block text-primary-700 text-sm font-medium mb-2">Status <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <select name="status" id="statusSelect" onchange="toggleScheduleFields()" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 appearance-none @error('status') border-red-500 @enderror">
                                            <option value="draft" {{ (old('status') ?? $content->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                            <option value="scheduled" {{ (old('status') ?? $content->status) == 'scheduled' ? 'selected' : '' }}>Siap Upload / Scheduled</option>
                                            <option value="uploaded" {{ (old('status') ?? $content->status) == 'uploaded' ? 'selected' : '' }}>Uploaded</option>
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                                            <i class="fas fa-chevron-down text-xs"></i>
                                        </div>
                                    </div>
                                    @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                @php
                                    $schedule = $content->schedules->first();
                                    $scheduleTime = $schedule ? $schedule->schedule_time->format('Y-m-d\TH:i') : '';
                                    $isScheduled = (old('status') ?? $content->status) == 'scheduled';
                                @endphp

                                <!-- Schedule Time -->
                                <div class="schedule-field {{ $isScheduled ? '' : 'hidden' }}">
                                    <label class="block text-primary-700 text-sm font-medium mb-2">Waktu Tayang <span class="text-red-500">*</span></label>
                                    <input type="datetime-local" name="schedule_time" value="{{ old('schedule_time') ?? $scheduleTime }}" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('schedule_time') border-red-500 @enderror">
                                    @error('schedule_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>


                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                        <a href="{{ route('leader.scheduler') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300 transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-lg shadow-blue-500/30 transition-all transform hover:scale-[1.02]">
                            <i class="fas fa-save mr-2"></i> Update Konten
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Side: Guidelines -->
        <div class="lg:col-span-1 space-y-6">
            <div class="glassmorphism rounded-2xl p-6">
                <h3 class="text-lg font-bold text-primary-900 mb-4">Panduan Konten</h3>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                        <p class="text-sm text-primary-700">Pastikan judul menarik dan sesuai dengan isi konten.</p>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                        <p class="text-sm text-primary-700">Gunakan hashtag yang relevan untuk jangkauan lebih luas.</p>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                        <p class="text-sm text-primary-700">Upload thumbnail yang eye-catching.</p>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                        <p class="text-sm text-primary-700">Atur jadwal tayang pada jam prime time.</p>
                    </div>
                </div>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6">
                <div class="flex items-center mb-4">
                    <i class="fas fa-lightbulb text-yellow-500 mr-2 text-xl"></i>
                    <h3 class="text-lg font-bold text-primary-900">Tips</h3>
                </div>
                <p class="text-sm text-primary-700 leading-relaxed">
                    Konten yang terhubung dengan Task akan memudahkan tracking progress tim Anda. Jangan lupa set reminder jika diperlukan!
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleScheduleFields() {
        const status = document.getElementById('statusSelect').value;
        const fields = document.querySelectorAll('.schedule-field');
        
        fields.forEach(field => {
            if (status === 'scheduled') {
                field.classList.remove('hidden');
                field.querySelector('input').required = true;
            } else {
                field.classList.add('hidden');
                field.querySelector('input').required = false;
            }
        });
    }

    // Call on load to set initial state
    document.addEventListener('DOMContentLoaded', toggleScheduleFields);

    // File input handlers for better UX
    document.getElementById('content_media').addEventListener('change', function(e) {
        const count = e.target.files.length;
        const label = document.getElementById('file-count');
        const previewContainer = document.getElementById('media-preview');
        previewContainer.innerHTML = ''; // Clear previous previews

        if (count > 0) {
            label.textContent = count + ' file dipilih';
            label.classList.remove('hidden');
            previewContainer.classList.remove('hidden');

            Array.from(e.target.files).forEach(file => {
                const fileType = file.type.split('/')[0];
                
                if (file.type.startsWith('video/')) {
                    // Create video element with full controls
                    const videoContainer = document.createElement('div');
                    videoContainer.className = 'relative group';
                    
                    const videoElement = document.createElement('video');
                    videoElement.src = URL.createObjectURL(file);
                    videoElement.className = 'w-full h-24 object-cover rounded-lg border border-gray-200';
                    videoElement.controls = true;
                    videoElement.preload = 'metadata';
                    videoElement.playsinline = true;
                    videoElement.muted = false;
                    videoElement.style.backgroundColor = '#f3f4f6';
                    videoElement.style.minHeight = '96px';
                    
                    // Add file info overlay
                    const fileInfo = document.createElement('div');
                    fileInfo.className = 'absolute top-1 right-1 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded';
                    fileInfo.textContent = (file.size / 1024 / 1024).toFixed(1) + 'MB';
                    
                    const videoType = document.createElement('div');
                    videoType.className = 'absolute bottom-1 left-1 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded';
                    videoType.innerHTML = '<i class="fas fa-video mr-1"></i>Preview';
                    
                    // Add loading indicator
                    const loadingIndicator = document.createElement('div');
                    loadingIndicator.className = 'absolute inset-0 bg-black bg-opacity-70 rounded-lg flex flex-col items-center justify-center';
                    loadingIndicator.innerHTML = '<div class="animate-spin rounded-full h-8 w-8 border-b-2 border-white mb-2"></div><span class="text-white text-xs">Loading...</span>';
                    
                    // Add status indicator
                    const statusIndicator = document.createElement('div');
                    statusIndicator.className = 'absolute top-1 left-1 bg-green-500 text-white text-xs px-2 py-1 rounded opacity-0';
                    statusIndicator.innerHTML = '<i class="fas fa-check mr-1"></i>Ready';
                    
                    videoContainer.appendChild(videoElement);
                    videoContainer.appendChild(fileInfo);
                    videoContainer.appendChild(videoType);
                    videoContainer.appendChild(loadingIndicator);
                    videoContainer.appendChild(statusIndicator);
                    
                    // Enhanced video event handlers
                    videoElement.addEventListener('loadstart', function() {
                        loadingIndicator.classList.remove('hidden');
                        statusIndicator.classList.add('opacity-0');
                    });
                    
                    videoElement.addEventListener('canplay', function() {
                        loadingIndicator.classList.add('hidden');
                        statusIndicator.classList.remove('opacity-0');
                        statusIndicator.classList.add('opacity-100');
                    });
                    
                    videoElement.addEventListener('loadeddata', function() {
                        loadingIndicator.classList.add('hidden');
                        statusIndicator.classList.remove('opacity-0');
                        statusIndicator.classList.add('opacity-100');
                    });
                    
                    // Handle video errors with better messaging
                    videoElement.addEventListener('error', function() {
                        loadingIndicator.classList.add('hidden');
                        videoElement.style.display = 'none';
                        videoContainer.innerHTML = `
                            <div class="w-full h-24 bg-gray-200 rounded-lg border border-gray-200 flex flex-col items-center justify-center">
                                <i class="fas fa-exclamation-triangle text-gray-500 text-lg mb-1"></i>
                                <span class="text-xs text-gray-600">Video tidak dapat dimuat</span>
                            </div>
                        `;
                    });
                    
                    // Add click handler for playback
                    videoElement.addEventListener('click', function() {
                        if (videoElement.paused) {
                            videoElement.play().catch(error => {
                                console.warn('Video play failed:', error);
                                videoElement.muted = true;
                                videoElement.play().catch(() => {
                                    console.warn('Video play with mute failed');
                                });
                            });
                        } else {
                            videoElement.pause();
                        }
                    });
                    
                    previewContainer.appendChild(videoContainer);
                    
                } else if (fileType === 'image') {
                    // Handle images (fallback)
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        const img = document.createElement('img');
                        img.src = event.target.result;
                        img.className = 'w-full h-24 object-cover rounded-lg border border-gray-200';
                        previewContainer.appendChild(img);
                    }
                    reader.readAsDataURL(file);
                }
            });
        } else {
            label.classList.add('hidden');
            previewContainer.classList.add('hidden');
        }
    });

    document.getElementById('thumbnail').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const label = document.getElementById('thumbnail-name');
        const previewContainer = document.getElementById('thumbnail-preview');
        const img = previewContainer.querySelector('img');

        if (file) {
            label.textContent = file.name;
            label.classList.remove('hidden');
            
            const reader = new FileReader();
            reader.onload = function(event) {
                img.src = event.target.result;
                previewContainer.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        } else {
            label.classList.add('hidden');
            previewContainer.classList.add('hidden');
        }
    });
</script>
@endsection
