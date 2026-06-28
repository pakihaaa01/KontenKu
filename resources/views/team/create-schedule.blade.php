@extends('layouts.dashboard')

@section('title', 'Buat Jadwal Konten')
@section('content')

<div class="w-full">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center space-x-3">
            <a href="{{ route('team.scheduler') }}" class="w-10 h-10 bg-white/70 hover:bg-white/90 rounded-xl flex items-center justify-center transition duration-300 shadow-sm">
                <i class="fas fa-arrow-left text-primary-600"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-primary-900">Buat Jadwal Konten</h1>
                <p class="text-primary-600">Rancang dan jadwalkan konten untuk media sosial Anda</p>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="glassmorphism rounded-2xl p-6">
        <form action="{{ route('team.content.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="space-y-6">
                <!-- Basic Information -->
                <div>
                    <h3 class="text-lg font-semibold text-primary-900 mb-4">Informasi Dasar</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Title -->
                        <div class="md:col-span-2">
                            <label class="block text-primary-700 text-sm font-medium mb-2">Judul Konten <span class="text-red-500">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('title') border-red-500 @enderror" placeholder="Masukkan judul konten" required>
                            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Platform -->
                        <div>
                            <label class="block text-primary-700 text-sm font-medium mb-2">Platform <span class="text-red-500">*</span></label>
                            <select name="platform" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('platform') border-red-500 @enderror" required>
                                <option value="">Pilih Platform</option>
                                <option value="tiktok" {{ old('platform') == 'tiktok' ? 'selected' : '' }}>TikTok</option>
                                <option value="instagram" {{ old('platform') == 'instagram' ? 'selected' : '' }}>Instagram</option>
                            </select>
                            @error('platform') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Category -->
                        <div>
                            <label class="block text-primary-700 text-sm font-medium mb-2">Kategori <span class="text-red-500">*</span></label>
                            <select name="content_category_id" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('content_category_id') border-red-500 @enderror" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('content_category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('content_category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Short Description -->
                        <div class="md:col-span-2">
                            <label class="block text-primary-700 text-sm font-medium mb-2">Deskripsi Singkat</label>
                            <textarea name="short_description" rows="2" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('short_description') border-red-500 @enderror" placeholder="Deskripsi singkat tentang konten">{{ old('short_description') }}</textarea>
                            @error('short_description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Content Details -->
                <div>
                    <h3 class="text-lg font-semibold text-primary-900 mb-4">Detail Konten</h3>
                    
                    <!-- Description -->
                    <div>
                        <label class="block text-primary-700 text-sm font-medium mb-2">Deskripsi (Caption)</label>
                        <textarea name="description" rows="4" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('description') border-red-500 @enderror" placeholder="Tulis caption konten di sini...">{{ old('description') }}</textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Content Ideas -->
                    <div>
                        <label class="block text-primary-700 text-sm font-medium mb-2">Ide Konten (Optional)</label>
                        <div class="bg-white/70 border border-gray-300 rounded-lg focus-within:ring-2 focus-within:ring-primary-500 focus-within:border-transparent transition duration-300 @error('content_ideas') border-red-500 @enderror">
                            <div id="content-ideas-editor" style="height: 200px;"></div>
                            <input type="hidden" name="content_ideas" id="content-ideas-input" value="{{ old('content_ideas') }}">
                        </div>
                        <p class="text-xs text-primary-600 mt-1">Gunakan editor ini untuk menyimpan ide, konsep, atau catatan untuk konten. Anda dapat menggunakan format teks, bullet points, dan lainnya.</p>
                        @error('content_ideas') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Hashtags -->
                        <div>
                            <label class="block text-primary-700 text-sm font-medium mb-2">Hashtags</label>
                            <input type="text" name="hashtags" value="{{ old('hashtags') }}" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('hashtags') border-red-500 @enderror" placeholder="#hashtag1, #hashtag2, #hashtag3">
                            <p class="text-xs text-primary-600 mt-1">Pisahkan dengan koma</p>
                            @error('hashtags') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Estimated Duration -->
                        <div>
                            <label class="block text-primary-700 text-sm font-medium mb-2">Durasi Estimasi (Detik)</label>
                            <input type="number" name="estimated_duration_sec" value="{{ old('estimated_duration_sec') }}" min="1" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('estimated_duration_sec') border-red-500 @enderror" placeholder="Contoh: 60">
                            @error('estimated_duration_sec') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Media Upload -->
                <div>
                    <h3 class="text-lg font-semibold text-primary-900 mb-4">Upload Media</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Content Media -->
                        <div>
                            <div class="group border-2 border-dashed border-gray-300 hover:border-blue-400 bg-white/50 hover:bg-blue-50/50 rounded-xl p-6 flex flex-col items-center justify-center text-center transition-all duration-300 cursor-pointer" onclick="document.getElementById('content_media').click()">
                                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-300">
                                    <i class="fas fa-cloud-upload-alt text-xl"></i>
                                </div>
                                <label class="block text-sm font-medium text-primary-700 mb-1 cursor-pointer">Upload Konten (Image/Video)</label>
                                <input type="file" id="content_media" name="content_media[]" multiple accept="image/*,video/*" class="hidden">
                                <p class="text-xs text-gray-500">Klik untuk upload atau drag & drop (Max 3 file, 50MB per file)</p>
                                <p id="file-count" class="text-xs text-blue-600 font-medium mt-2 hidden">0 file dipilih</p>
                            </div>
                            @error('content_media') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            @error('content_media.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                            <!-- Media Preview Container -->
                            <div id="media-preview" class="grid grid-cols-2 gap-2 mt-4 hidden"></div>
                        </div>

                        <!-- Thumbnail -->
                        <div>
                            <div class="group border-2 border-dashed border-gray-300 hover:border-purple-400 bg-white/50 hover:bg-purple-50/50 rounded-xl p-6 flex flex-col items-center justify-center text-center transition-all duration-300 cursor-pointer" onclick="document.getElementById('thumbnail').click()">
                                <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-300">
                                    <i class="fas fa-image text-xl"></i>
                                </div>
                                <label class="block text-sm font-medium text-primary-700 mb-1 cursor-pointer">Upload Thumbnail</label>
                                <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="hidden">
                                <p class="text-xs text-gray-500">Klik untuk upload atau drag & drop (Max 5MB)</p>
                                <p id="thumbnail-name" class="text-xs text-purple-600 font-medium mt-2 hidden"></p>
                            </div>
                            @error('thumbnail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                            <!-- Thumbnail Preview -->
                            <div id="thumbnail-preview" class="mt-4 hidden">
                                <img src="" alt="Thumbnail Preview" class="w-full h-32 object-cover rounded-lg border border-gray-200">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Images Section -->
                <div>
                    <h4 class="text-md font-semibold text-primary-800 mb-3">Gambar Tambahan (Optional)</h4>
                    <p class="text-xs text-primary-600 mb-4">Upload gambar referensi atau ide tambahan (Max 10 gambar, 2MB per gambar)</p>
                    
                    <!-- New Images Upload -->
                    <div class="group border-2 border-dashed border-gray-300 hover:border-green-400 bg-white/50 hover:bg-green-50/50 rounded-xl p-6 flex flex-col items-center justify-center text-center transition-all duration-300 cursor-pointer" onclick="document.getElementById('additional_images').click()">
                        <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-images text-xl"></i>
                        </div>
                        <label class="block text-sm font-medium text-primary-700 mb-1 cursor-pointer">Upload Gambar Tambahan</label>
                        <input type="file" id="additional_images" name="additional_images[]" multiple accept="image/jpeg,image/jpg,image/png,image/gif,image/webp,image/svg+xml" class="hidden">
                        <p class="text-xs text-gray-500">Klik untuk upload atau drag & drop (Hanya format JPG, PNG, GIF, WEBP, SVG)</p>
                        <p id="additional-count" class="text-xs text-green-600 font-medium mt-2 hidden">0 gambar dipilih</p>
                        <div id="image-error" class="text-red-500 text-xs mt-2 hidden"></div>
                    </div>
                    @error('additional_images') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    @error('additional_images.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                    <!-- Additional Images Preview Container -->
                    <div id="additional-preview" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 mt-4 hidden"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Status -->
                    <div>
                        <label class="block text-primary-700 text-sm font-medium mb-2">Status <span class="text-red-500">*</span></label>
                        <select name="status" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('status') border-red-500 @enderror" required>
                            <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="scheduled" {{ old('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                            <option value="uploaded" {{ old('status') == 'uploaded' ? 'selected' : '' }}>Uploaded</option>
                        </select>
                        @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Schedule Time -->
                    <div>
                        <label class="block text-primary-700 text-sm font-medium mb-2">Waktu Schedule</label>
                        <input type="datetime-local" name="schedule_time" value="{{ old('schedule_time') }}" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('schedule_time') border-red-500 @enderror">
                        <p class="text-xs text-primary-600 mt-1">Diisi jika status Scheduled</p>
                        @error('schedule_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Task -->
                    <div>
                        <label class="block text-primary-700 text-sm font-medium mb-2">Tugas (Optional)</label>
                        <select name="task_id" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('task_id') border-red-500 @enderror">
                            <option value="">Pilih Tugas</option>
                            @foreach($tasks as $task)
                                <option value="{{ $task->id }}" {{ old('task_id') == $task->id ? 'selected' : '' }}>
                                    {{ $task->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('task_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>


            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('team.scheduler') }}" class="px-6 py-3 text-primary-600 hover:text-primary-700 font-medium transition duration-300">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition duration-300 flex items-center space-x-2">
                    <i class="fas fa-save"></i>
                    <span>Simpan Konten</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Initialize Quill.js Editor for Content Ideas
    let quill;
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Quill editor with enhanced toolbar
        quill = new Quill('#content-ideas-editor', {
            theme: 'snow',
            placeholder: 'Tulis ide, konsep, atau catatan untuk konten ini...',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                    [{ 'font': [] }],
                    [{ 'size': ['small', false, 'large', 'huge'] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'script': 'sub'}, { 'script': 'super' }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }, { 'indent': '-1'}, { 'indent': '+1' }],
                    [{ 'direction': 'rtl' }],
                    [{ 'align': [] }],
                    ['link', 'image', 'video'],
                    ['blockquote', 'code-block'],
                    ['clean']
                ]
            }
        });

        // Set initial content if exists
        const initialContent = document.getElementById('content-ideas-input').value;
        if (initialContent) {
            quill.root.innerHTML = initialContent;
        }

        // Sync content with hidden input on change
        quill.on('text-change', function() {
            document.getElementById('content-ideas-input').value = quill.root.innerHTML;
        });
    });

    // Image validation function
    function validateImageFiles(files) {
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
        const validFiles = [];
        const invalidFiles = [];
        
        Array.from(files).forEach(file => {
            if (allowedTypes.includes(file.type)) {
                validFiles.push(file);
            } else {
                invalidFiles.push(file.name);
            }
        });
        
        return { validFiles, invalidFiles };
    }

    // Show image validation error
    function showImageError(message) {
        const errorDiv = document.getElementById('image-error');
        errorDiv.textContent = message;
        errorDiv.classList.remove('hidden');
        setTimeout(() => {
            errorDiv.classList.add('hidden');
        }, 5000);
    }

    // Content Media Upload Handler
    document.getElementById('content_media').addEventListener('change', function(e) {
        const files = e.target.files;
        const count = files.length;
        const label = document.getElementById('file-count');
        const previewContainer = document.getElementById('media-preview');
        previewContainer.innerHTML = ''; // Clear previous previews

        if (count > 0) {
            label.textContent = count + ' file dipilih';
            label.classList.remove('hidden');
            previewContainer.classList.remove('hidden');

            Array.from(files).forEach(file => {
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

    // Thumbnail Upload Handler
    document.getElementById('thumbnail').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const label = document.getElementById('thumbnail-name');
        const previewContainer = document.getElementById('thumbnail-preview');
        const img = previewContainer.querySelector('img');

        // Validate thumbnail is an image
        if (file && !file.type.startsWith('image/')) {
            showImageError('File thumbnail harus berupa gambar (JPG, PNG, GIF, WEBP, SVG)');
            e.target.value = ''; // Clear the input
            label.classList.add('hidden');
            previewContainer.classList.add('hidden');
            return;
        }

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

    // Additional Images Upload Handler with validation
    document.getElementById('additional_images').addEventListener('change', function(e) {
        const files = e.target.files;
        
        // Validate all files are images
        const validation = validateImageFiles(files);
        
        if (validation.invalidFiles.length > 0) {
            showImageError('File berikut bukan gambar yang valid: ' + validation.invalidFiles.join(', '));
            e.target.value = ''; // Clear the input
            document.getElementById('additional-count').classList.add('hidden');
            document.getElementById('additional-preview').classList.add('hidden');
            return;
        }

        const count = validation.validFiles.length;
        const label = document.getElementById('additional-count');
        const previewContainer = document.getElementById('additional-preview');
        previewContainer.innerHTML = ''; // Clear previous previews

        if (count > 0) {
            label.textContent = count + ' gambar dipilih';
            label.classList.remove('hidden');
            previewContainer.classList.remove('hidden');

            validation.validFiles.forEach(file => {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.className = 'w-full h-24 object-cover rounded-lg border border-gray-200';
                    previewContainer.appendChild(img);
                }
                reader.readAsDataURL(file);
            });
        } else {
            label.classList.add('hidden');
            previewContainer.classList.add('hidden');
        }
    });

    // Form submission validation
    document.querySelector('form').addEventListener('submit', function(e) {
        // Sync Quill content to hidden input one more time
        if (quill) {
            document.getElementById('content-ideas-input').value = quill.root.innerHTML;
        }

        // Additional file validation before submission
        const additionalFiles = document.getElementById('additional_images').files;
        if (additionalFiles.length > 0) {
            const validation = validateImageFiles(additionalFiles);
            if (validation.invalidFiles.length > 0) {
                e.preventDefault();
                showImageError('Tidak dapat mengirim form: File berikut bukan gambar yang valid: ' + validation.invalidFiles.join(', '));
                return false;
            }
        }
    });
</script>
@endsection
