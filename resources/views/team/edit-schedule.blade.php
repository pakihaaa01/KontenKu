@extends('layouts.dashboard')

@section('title', 'Edit Schedule Content - SocialManager')
@section('page-title', 'Edit Schedule Content')
@section('page-description', 'Edit jadwal konten Anda')

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('team.scheduler') }}" class="inline-flex items-center text-primary-600 hover:text-primary-500 transition duration-300">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Scheduler
        </a>
    </div>

    <!-- Form Section - Full Width -->
    <div class="w-full">
            <div class="glassmorphism rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-primary-900">Edit Jadwal Konten</h3>
                    
                    <form action="{{ route('team.content.delete', $content->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus konten ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium flex items-center">
                            <i class="fas fa-trash-alt mr-2"></i>
                            Hapus Konten
                        </button>
                    </form>
                </div>

                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-red-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">
                                    Terjadi kesalahan saat memproses data:
                                </h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <ul class="list-disc list-inside space-y-1">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="mt-3">
                                    <button type="button" onclick="this.parentElement.parentElement.parentElement.parentElement.remove()" class="text-sm bg-red-100 text-red-800 px-2 py-1 rounded hover:bg-red-200">
                                        <i class="fas fa-times mr-1"></i>Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-times-circle text-red-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800">Error</p>
                                <p class="mt-1 text-sm text-red-700">{{ session('error') }}</p>
                            </div>
                            <div class="ml-auto pl-3">
                                <div class="-mx-1.5 -my-1.5">
                                    <button type="button" onclick="this.parentElement.parentElement.parentElement.parentElement.remove()" class="inline-flex bg-red-100 rounded-md p-1.5 text-red-500 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                        <span class="sr-only">Dismiss</span>
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">Berhasil</p>
                                <p class="mt-1 text-sm text-green-700">{{ session('success') }}</p>
                            </div>
                            <div class="ml-auto pl-3">
                                <div class="-mx-1.5 -my-1.5">
                                    <button type="button" onclick="this.parentElement.parentElement.parentElement.parentElement.remove()" class="inline-flex bg-green-100 rounded-md p-1.5 text-green-500 hover:bg-green-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        <span class="sr-only">Dismiss</span>
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('team.content.update', $content->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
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
                                <textarea name="description" rows="4" class="w-full bg-white/70 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition duration-300 @error('description') border-red-500 @enderror" placeholder="Tulis caption konten di sini...">{{ old('description') ?? $content->description }}</textarea>
                                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Content Ideas -->
                            <div>
                                <label class="block text-primary-700 text-sm font-medium mb-2">Ide Konten (Optional)</label>
                                <div class="bg-white/70 border border-gray-300 rounded-lg focus-within:ring-2 focus-within:ring-primary-500 focus-within:border-transparent transition duration-300 @error('content_ideas') border-red-500 @enderror">
                                    <div id="content-ideas-editor" style="height: 200px;"></div>
                                    <input type="hidden" name="content_ideas" id="content-ideas-input" value="{{ old('content_ideas') ?? $content->content_ideas }}">
                                </div>
                                <p class="text-xs text-primary-600 mt-1">Gunakan editor ini untuk menyimpan ide, konsep, atau catatan untuk konten. Anda dapat menggunakan format teks, bullet points, dan lainnya.</p>
                                @error('content_ideas') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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

                            <!-- Existing Videos Preview -->
                            @if($content->contentMedia && $content->contentMedia->count() > 0)
                                <div class="mb-4">
                                    <h5 class="text-sm font-medium text-primary-700 mb-2">Video Yang Sudah Ada:</h5>
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                        @foreach($content->contentMedia as $media)
                                            @if($media->filesMedia && $media->filesMedia->type === 'video')
                                                <div class="relative group video-container" data-media-id="{{ $media->id }}">
                                                    <video 
                                                           class="w-full h-24 object-cover rounded-lg border border-gray-200 cursor-pointer video-player-enhanced"
                                                           controls
                                                           preload="auto"
                                                           playsinline
                                                           webkit-playsinline
                                                           muted
                                                           poster=""
                                                           style="background-color: #f3f4f6; min-height: 96px;"
                                                           data-video-path="{{ Storage::url($media->filesMedia->path) }}"
                                                           data-video-type="{{ $media->filesMedia->mime_type }}"
                                                           data-video-size="{{ number_format($media->filesMedia->size / 1024 / 1024, 1) }}MB"
                                                           onerror="handleVideoError(this)"
                                                           onloadstart="showVideoLoading(this)"
                                                           oncanplay="hideVideoLoading(this)"
                                                           onloadeddata="hideVideoLoading(this)"
                                                           onclick="toggleVideoPlayback(this)">
                                                        <source src="{{ Storage::url($media->filesMedia->path) }}" type="{{ $media->filesMedia->mime_type }}">
                                                        <source src="{{ Storage::url($media->filesMedia->path) }}" type="video/mp4">
                                                        <source src="{{ Storage::url($media->filesMedia->path) }}" type="video/webm">
                                                        <source src="{{ Storage::url($media->filesMedia->path) }}" type="video/ogg">
                                                        <p class="text-xs text-gray-500 p-2">Browser Anda tidak mendukung pemutar video.</p>
                                                    </video>
                                                    
                                                    <!-- Enhanced Loading Indicator -->
                                                    <div class="loading-indicator hidden absolute inset-0 bg-black bg-opacity-70 rounded-lg flex flex-col items-center justify-center">
                                                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-white mb-2"></div>
                                                        <span class="text-white text-xs">Loading...</span>
                                                    </div>
                                                    
                                                    <!-- Video Controls Overlay -->
                                                    <div class="controls-overlay absolute inset-0 bg-black bg-opacity-0 hover:bg-opacity-30 transition-all duration-300 rounded-lg flex items-center justify-center opacity-0 hover:opacity-100">
                                                        <button type="button" class="play-button bg-white bg-opacity-90 hover:bg-opacity-100 rounded-full p-3 shadow-lg transform hover:scale-110 transition-all duration-200" onclick="toggleVideoPlayback(this.closest('.video-container').querySelector('video'))">
                                                            <i class="fas fa-play text-primary-600 text-lg"></i>
                                                        </button>
                                                    </div>
                                                    
                                                    <!-- File Information Overlays -->
                                                    <div class="absolute top-1 right-1 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded">
                                                        {{ number_format($media->filesMedia->size / 1024 / 1024, 1) }}MB
                                                    </div>
                                                    <div class="absolute bottom-1 left-1 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded">
                                                        <i class="fas fa-video mr-1"></i>Video
                                                    </div>
                                                    
                                                    <!-- Video Status Indicator -->
                                                    <div class="absolute top-1 left-1 bg-green-500 text-white text-xs px-2 py-1 rounded opacity-0 video-status">
                                                        <i class="fas fa-check mr-1"></i>Ready
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mt-3">
                                        <p class="text-xs text-blue-700 mb-2">
                                            <i class="fas fa-play-circle mr-1"></i>
                                            <strong>Cara Menggunakan:</strong>
                                        </p>
                                        <ul class="text-xs text-blue-600 space-y-1">
                                            <li>• Klik pada video atau tombol play untuk memutar</li>
                                            <li>• Gunakan kontrol video untuk pause, volume, dan fullscreen</li>
                                            <li>• Video akan dimuat otomatis untuk pengalaman yang lebih baik</li>
                                        </ul>
                                    </div>
                                </div>
                            @endif

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <div class="group border-2 border-dashed border-gray-300 hover:border-blue-400 bg-white/50 hover:bg-blue-50/50 rounded-xl p-6 flex flex-col items-center justify-center text-center transition-all duration-300 cursor-pointer" onclick="document.getElementById('content_media').click()">
                                        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-300">
                                            <i class="fas fa-video text-xl"></i>
                                        </div>
                                        <label class="block text-sm font-medium text-primary-700 mb-1 cursor-pointer">Tambah Video Konten</label>
                                        <input type="file" id="content_media" name="content_media[]" multiple accept="video/mp4,video/mov,video/avi,video/wmv,video/flv,video/webm,video/mkv" class="hidden">
                                        <p class="text-xs text-gray-500">Hanya file video yang diterima (Max 50MB per file)</p>
                                        <p id="file-count" class="text-xs text-blue-600 font-medium mt-2 hidden">0 video dipilih</p>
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
                                        <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp,image/svg+xml" class="hidden">
                                        <p class="text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah (Hanya format JPG, PNG, GIF, WEBP, SVG)</p>
                                        <p id="thumbnail-name" class="text-xs text-purple-600 font-medium mt-2 hidden"></p>
                                        <div id="thumbnail-error" class="text-red-500 text-xs mt-2 hidden"></div>
                                    </div>
                                    @error('thumbnail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                                    <!-- Thumbnail Preview -->
                                    <div id="thumbnail-preview" class="mt-4 hidden">
                                        <img src="" alt="Thumbnail Preview" class="w-full h-32 object-cover rounded-lg border border-gray-200">
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Images Section -->
                            <div class="mt-6">
                                <h4 class="text-md font-semibold text-primary-800 mb-3">Gambar Tambahan (Optional)</h4>
                                <p class="text-xs text-primary-600 mb-4">Upload gambar referensi atau ide tambahan (Max 10 gambar, 2MB per gambar)</p>
                                
                                <!-- Existing Additional Images -->
                                @if($content->contentImages && $content->contentImages->count() > 0)
                                    <div class="mb-4">
                                        <h5 class="text-sm font-medium text-primary-700 mb-2">Gambar Yang Sudah Ada:</h5>
                                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                            @foreach($content->contentImages as $image)
                                                <div class="relative group" data-image-id="{{ $image->id }}">
                                                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="Additional Image" class="w-full h-24 object-cover rounded-lg border border-gray-200">
                                                    <button type="button" onclick="removeExistingImage({{ $image->id }})" class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200 hover:bg-red-600">
                                                        <i class="fas fa-times text-xs"></i>
                                                    </button>
                                                    <input type="hidden" name="removed_images[]" id="removed-image-{{ $image->id }}" value="">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- New Images Upload -->
                                <div class="group border-2 border-dashed border-gray-300 hover:border-green-400 bg-white/50 hover:bg-green-50/50 rounded-xl p-6 flex flex-col items-center justify-center text-center transition-all duration-300 cursor-pointer" onclick="document.getElementById('additional_images').click()">
                                    <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-300">
                                        <i class="fas fa-images text-xl"></i>
                                    </div>
                                    <label class="block text-sm font-medium text-primary-700 mb-1 cursor-pointer">Tambah Gambar Tambahan</label>
                                    <input type="file" id="additional_images" name="additional_images[]" multiple accept="image/jpeg,image/jpg,image/png,image/gif,image/webp,image/svg+xml" class="hidden">
                                    <p class="text-xs text-gray-500">Klik untuk upload atau drag & drop (Hanya format JPG, PNG, GIF, WEBP, SVG)</p>
                                    <p id="additional-count" class="text-xs text-green-600 font-medium mt-2 hidden">0 gambar dipilih</p>
                                    <div id="edit-image-error" class="text-red-500 text-xs mt-2 hidden"></div>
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
                        <a href="{{ route('team.scheduler') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300 transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-lg shadow-blue-500/30 transition-all transform hover:scale-[1.02]">
                            <i class="fas fa-save mr-2"></i> Update Konten
                        </button>
                    </div>
                </form>
            </div>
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

    // Image validation functions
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

    function showImageError(message, isEdit = false) {
        const errorId = isEdit ? 'edit-image-error' : 'image-error';
        const errorDiv = document.getElementById(errorId);
        if (errorDiv) {
            errorDiv.textContent = message;
            errorDiv.classList.remove('hidden');
            setTimeout(() => {
                errorDiv.classList.add('hidden');
            }, 5000);
        }
    }

    // Enhanced Video Functions
    function handleVideoError(video) {
        const container = video.closest('.video-container');
        const loadingIndicator = container.querySelector('.loading-indicator');
        const statusIndicator = container.querySelector('.video-status');
        
        loadingIndicator.classList.add('hidden');
        video.style.display = 'none';
        
        // Show error state
        container.innerHTML = `
            <div class="w-full h-24 bg-gray-200 rounded-lg border border-gray-200 flex flex-col items-center justify-center">
                <i class="fas fa-exclamation-triangle text-gray-500 text-lg mb-1"></i>
                <span class="text-xs text-gray-600">Video tidak dapat dimuat</span>
            </div>
        `;
    }
    
    function showVideoLoading(video) {
        const container = video.closest('.video-container');
        const loadingIndicator = container.querySelector('.loading-indicator');
        const statusIndicator = container.querySelector('.video-status');
        
        if (loadingIndicator) {
            loadingIndicator.classList.remove('hidden');
        }
        if (statusIndicator) {
            statusIndicator.classList.add('opacity-0');
        }
    }
    
    function hideVideoLoading(video) {
        const container = video.closest('.video-container');
        const loadingIndicator = container.querySelector('.loading-indicator');
        const statusIndicator = container.querySelector('.video-status');
        
        if (loadingIndicator) {
            loadingIndicator.classList.add('hidden');
        }
        if (statusIndicator) {
            statusIndicator.classList.remove('opacity-0');
            statusIndicator.classList.add('opacity-100');
        }
    }
    
    function toggleVideoPlayback(video) {
        if (!video) return;
        
        try {
            if (video.paused) {
                video.play().then(() => {
                    console.log('Video playing successfully');
                }).catch(error => {
                    console.warn('Video play failed:', error);
                    // Try with user interaction
                    video.muted = true;
                    video.play().catch(() => {
                        console.warn('Video play with mute failed');
                    });
                });
            } else {
                video.pause();
            }
        } catch (error) {
            console.warn('Video toggle failed:', error);
        }
    }
    
    // Initialize video event listeners
    document.addEventListener('DOMContentLoaded', function() {
        const videos = document.querySelectorAll('.video-player-enhanced');
        videos.forEach(video => {
            video.addEventListener('loadstart', () => showVideoLoading(video));
            video.addEventListener('canplay', () => hideVideoLoading(video));
            video.addEventListener('loadeddata', () => hideVideoLoading(video));
            video.addEventListener('error', () => handleVideoError(video));
            
            // Add click handler if not already added
            if (!video.hasAttribute('onclick')) {
                video.addEventListener('click', () => toggleVideoPlayback(video));
            }
        });
    });

    // File input handlers for better UX
    document.getElementById('content_media').addEventListener('change', function(e) {
        const count = e.target.files.length;
        const label = document.getElementById('file-count');
        const previewContainer = document.getElementById('media-preview');
        previewContainer.innerHTML = ''; // Clear previous previews

        if (count > 0) {
            label.textContent = count + ' video dipilih';
            label.classList.remove('hidden');
            previewContainer.classList.remove('hidden');

            Array.from(e.target.files).forEach(file => {
                const fileType = file.type.split('/')[0];
                
                if (fileType === 'video') {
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
                    
                    // Add file info overlay
                    const fileInfo = document.createElement('div');
                    fileInfo.className = 'absolute top-1 right-1 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded';
                    fileInfo.textContent = (file.size / 1024 / 1024).toFixed(1) + 'MB';
                    
                    const videoType = document.createElement('div');
                    videoType.className = 'absolute bottom-1 left-1 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded';
                    videoType.innerHTML = '<i class="fas fa-video mr-1"></i>Preview';
                    
                    // Add loading indicator
                    const loadingIndicator = document.createElement('div');
                    loadingIndicator.className = 'absolute inset-0 bg-black bg-opacity-50 rounded-lg flex items-center justify-center';
                    loadingIndicator.innerHTML = '<div class="animate-spin rounded-full h-6 w-6 border-b-2 border-white"></div>';
                    
                    videoContainer.appendChild(videoElement);
                    videoContainer.appendChild(fileInfo);
                    videoContainer.appendChild(videoType);
                    videoContainer.appendChild(loadingIndicator);
                    
                    // Hide loading indicator when video can play
                    videoElement.addEventListener('canplay', function() {
                        loadingIndicator.style.display = 'none';
                    });
                    
                    // Handle video errors
                    videoElement.addEventListener('error', function() {
                        videoContainer.innerHTML = '<div class="w-full h-24 bg-gray-200 rounded-lg border border-gray-200 flex items-center justify-center"><i class="fas fa-exclamation-triangle text-gray-500"></i></div>';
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
        const errorDiv = document.getElementById('thumbnail-error');

        // Validate thumbnail is an image
        if (file && !file.type.startsWith('image/')) {
            showImageError('File thumbnail harus berupa gambar (JPG, PNG, GIF, WEBP, SVG)', true);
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
            showImageError('File berikut bukan gambar yang valid: ' + validation.invalidFiles.join(', '), true);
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
                    // Create container for image with remove button
                    const imageContainer = document.createElement('div');
                    imageContainer.className = 'relative group';
                    
                    // Create image element
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.className = 'w-full h-24 object-cover rounded-lg border border-gray-200';
                    
                    // Create remove button
                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.className = 'absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200 hover:bg-red-600';
                    removeButton.innerHTML = '<i class="fas fa-times text-xs"></i>';
                    removeButton.onclick = function() {
                        removeNewImage(imageContainer, file);
                    };
                    
                    // Create filename overlay
                    const fileInfo = document.createElement('div');
                    fileInfo.className = 'absolute bottom-1 left-1 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded truncate max-w-full';
                    fileInfo.textContent = file.name;
                    
                    imageContainer.appendChild(img);
                    imageContainer.appendChild(removeButton);
                    imageContainer.appendChild(fileInfo);
                    previewContainer.appendChild(imageContainer);
                }
                reader.readAsDataURL(file);
            });
        } else {
            label.classList.add('hidden');
            previewContainer.classList.add('hidden');
        }
    });

    // Function to remove existing image
    window.removeExistingImage = function(imageId) {
        const imageElement = document.querySelector(`[data-image-id="${imageId}"]`);
        const hiddenInput = document.getElementById(`removed-image-${imageId}`);
        
        if (imageElement && hiddenInput) {
            // Mark for removal
            hiddenInput.value = imageId;
            // Hide the image element
            imageElement.style.opacity = '0.5';
            imageElement.style.filter = 'grayscale(100%)';
        }
    };

    // Function to remove newly uploaded image
    window.removeNewImage = function(imageContainer, fileToRemove) {
        // Remove from preview
        imageContainer.remove();
        
        // Update the file input by creating a new FileList without the removed file
        const fileInput = document.getElementById('additional_images');
        const currentFiles = Array.from(fileInput.files);
        
        // Remove the specific file from the array
        const filteredFiles = currentFiles.filter(file => 
            !(file.name === fileToRemove.name && 
              file.size === fileToRemove.size && 
              file.lastModified === fileToRemove.lastModified)
        );
        
        // Create a new DataTransfer object to set the files
        const dt = new DataTransfer();
        filteredFiles.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
        
        // Update count and visibility
        const count = filteredFiles.length;
        const label = document.getElementById('additional-count');
        const previewContainer = document.getElementById('additional-preview');
        
        if (count > 0) {
            label.textContent = count + ' gambar dipilih';
            label.classList.remove('hidden');
            previewContainer.classList.remove('hidden');
        } else {
            label.classList.add('hidden');
            previewContainer.classList.add('hidden');
        }
    };

    // Enhanced Form submission validation with debugging
    document.querySelector('form').addEventListener('submit', function(e) {
        console.log('🔍 Form submission started at:', new Date().toISOString());
        console.log('📋 Form data preview:', {
            method: this.method,
            action: this.action,
            formData: Object.fromEntries(new FormData(this))
        });

        // Sync Quill content to hidden input one more time
        if (quill) {
            document.getElementById('content-ideas-input').value = quill.root.innerHTML;
            console.log('📝 Quill content synced:', quill.root.innerHTML.length, 'characters');
        }

        // Validate required fields
        const requiredFields = this.querySelectorAll('[required]');
        const missingFields = [];
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                missingFields.push(field.name || field.id || 'Unknown field');
                field.classList.add('border-red-500');
            } else {
                field.classList.remove('border-red-500');
            }
        });

        if (missingFields.length > 0) {
            e.preventDefault();
            console.error('❌ Missing required fields:', missingFields);
            alert('⚠️ Field berikut harus diisi:\n• ' + missingFields.join('\n• '));
            return false;
        }

        // Additional file validation before submission
        const additionalFiles = document.getElementById('additional_images').files;
        if (additionalFiles.length > 0) {
            const validation = validateImageFiles(additionalFiles);
            if (validation.invalidFiles.length > 0) {
                e.preventDefault();
                console.error('❌ Invalid image files:', validation.invalidFiles);
                showImageError('Tidak dapat mengirim form: File berikut bukan gambar yang valid: ' + validation.invalidFiles.join(', '), true);
                return false;
            } else {
                console.log('✅ Image validation passed for', validation.validFiles.length, 'files');
            }
        }

        // Validate thumbnail if provided
        const thumbnailFile = document.getElementById('thumbnail').files[0];
        if (thumbnailFile) {
            if (!thumbnailFile.type.startsWith('image/')) {
                e.preventDefault();
                console.error('❌ Invalid thumbnail file type:', thumbnailFile.type);
                showImageError('File thumbnail harus berupa gambar (JPG, PNG, GIF, WEBP, SVG)', true);
                return false;
            } else {
                console.log('✅ Thumbnail validation passed:', thumbnailFile.name, thumbnailFile.size + ' bytes');
            }
        }

        // Log file information
        const files = {
            thumbnail: thumbnailFile ? { name: thumbnailFile.name, size: thumbnailFile.size, type: thumbnailFile.type } : null,
            additional_images: Array.from(additionalFiles).map(f => ({ name: f.name, size: f.size, type: f.type })),
            removed_images: Array.from(document.querySelectorAll('input[name="removed_images[]"]'))
                .filter(input => input.value)
                .map(input => input.value)
        };

        console.log('📎 File summary:', files);

        // Show submission feedback
        const submitButton = this.querySelector('button[type="submit"]');
        const originalText = submitButton.innerHTML;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
        submitButton.disabled = true;

        // Re-enable button after 10 seconds as fallback
        setTimeout(() => {
            submitButton.innerHTML = originalText;
            submitButton.disabled = false;
        }, 10000);

        console.log('🚀 Form ready for submission');
    });
</script>
@endsection
