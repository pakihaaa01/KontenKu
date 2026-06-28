<div class="space-y-6">
    <!-- Input Form -->
    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 shadow-lg border border-white/20">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-robot mr-3 text-purple-600"></i>
                    AI Content Generator
                </h3>
                <p class="text-sm text-gray-600 mt-1">Buat konten kreatif untuk media sosial</p>
            </div>
            
            <!-- Toggle Switch -->
            <div class="flex items-center space-x-3 bg-gray-50 rounded-full p-1">
                <span class="text-sm text-gray-600 {{ !$useCustomRequest ? 'font-semibold text-purple-600 bg-white px-3 py-1 rounded-full shadow-sm' : 'px-3 py-1' }}">
                    <i class="fas fa-bolt mr-1"></i> Simple
                </span>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="useCustomRequest" class="sr-only peer">
                    <div class="w-12 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[3px] after:left-[3px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gradient-to-r peer-checked:from-purple-600 peer-checked:to-pink-600"></div>
                </label>
                <span class="text-sm text-gray-600 {{ $useCustomRequest ? 'font-semibold text-purple-600 bg-white px-3 py-1 rounded-full shadow-sm' : 'px-3 py-1' }}">
                    <i class="fas fa-terminal mr-1"></i> Custom
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
            @if(!$useCustomRequest)
                <!-- Simple Mode -->
                <div class="lg:col-span-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
                        Tema Konten
                    </label>
                    <div class="relative">
                        <input wire:model="topic" type="text" 
                            placeholder="Contoh: 'tips produktivitas', 'motivasi kerja', 'tutorial cooking'" 
                            class="w-full rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all text-gray-800 placeholder-gray-400 pl-4 pr-4 py-3 text-sm">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                            <i class="fas fa-magic text-purple-400"></i>
                        </div>
                    </div>
                    @error('topic') <span class="text-red-500 text-xs mt-1 flex items-center"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</span> @enderror
                </div>
            @else
                <!-- Custom Mode -->
                <div class="lg:col-span-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-keyboard mr-2 text-blue-500"></i>
                        Permintaan Spesifik
                    </label>
                    <div class="relative">
                        <input wire:model="customRequest" type="text" 
                            placeholder="Tulis permintaan detailmu di sini..." 
                            class="w-full rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all text-gray-800 placeholder-gray-400 pl-4 pr-4 py-3 text-sm">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                            <i class="fas fa-edit text-blue-400"></i>
                        </div>
                    </div>
                    @error('customRequest') <span class="text-red-500 text-xs mt-1 flex items-center"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</span> @enderror
                </div>
            @endif
            
            <!-- Platform Selection -->
            <div class="lg:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-share-alt mr-2 text-green-500"></i>
                    Platform
                </label>
                <div class="relative">
                    <select wire:model="platform" class="w-full rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all text-gray-800 pl-4 pr-10 py-3 text-sm appearance-none bg-white">
                        <option value="instagram">
                            <i class="fab fa-instagram mr-2 text-pink-500"></i>Instagram
                        </option>
                        <option value="tiktok">
                            <i class="fab fa-tiktok mr-2 text-black"></i>TikTok
                        </option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </div>
                </div>
            </div>

            <!-- Idea Count Selector -->
            <div class="lg:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-list-ol mr-2 text-indigo-500"></i>
                    Jumlah Ide
                </label>
                <div class="relative">
                    <input wire:model="ideaCount" type="number" min="1" max="10" 
                        class="w-full rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all text-center font-bold text-lg text-purple-600 pl-4 pr-4 py-3">
                    <div class="flex justify-between mt-1 text-xs text-gray-400 px-1">
                        <span>1</span>
                        <span>10</span>
                    </div>
                </div>
            </div>

            <!-- Generate Button -->
            <div class="lg:col-span-3">
                <button wire:click="generate" wire:loading.attr="disabled" 
                    class="w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white px-6 py-3 rounded-xl font-bold transition-all flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span wire:loading.remove wire:target="generate">
                        <i class="fas fa-magic mr-2"></i> Generate AI
                    </span>
                    <span wire:loading wire:target="generate">
                        <i class="fas fa-circle-notch fa-spin mr-2"></i> Generating...
                    </span>
                </button>
            </div>
        </div>

        <!-- Quick Examples -->
        <div class="mt-6">
            <div class="flex items-center mb-3">
                <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                <p class="text-sm font-semibold text-gray-700">✨ Contoh Tema Populer:</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <button wire:click="$set('topic', 'tips produktivitas kerja')" 
                    class="text-sm bg-gradient-to-r from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 text-purple-700 px-4 py-3 rounded-xl border border-purple-200 transition-all hover:shadow-md text-left">
                    <i class="fas fa-bolt mr-2 text-purple-500"></i>
                    Tips Produktivitas Kerja
                </button>
                <button wire:click="$set('topic', 'motivasi pagi untuk memulai hari')" 
                    class="text-sm bg-gradient-to-r from-blue-50 to-cyan-50 hover:from-blue-100 hover:to-cyan-100 text-blue-700 px-4 py-3 rounded-xl border border-blue-200 transition-all hover:shadow-md text-left">
                    <i class="fas fa-sun mr-2 text-blue-500"></i>
                    Motivasi Pagi
                </button>
                <button wire:click="$set('topic', 'tutorial cooking sederhana')" 
                    class="text-sm bg-gradient-to-r from-green-50 to-emerald-50 hover:from-green-100 hover:to-emerald-100 text-green-700 px-4 py-3 rounded-xl border border-green-200 transition-all hover:shadow-md text-left">
                    <i class="fas fa-utensils mr-2 text-green-500"></i>
                    Tutorial Cooking
                </button>
                <button wire:click="$set('topic', 'ide konten tiktok viral')" 
                    class="text-sm bg-gradient-to-r from-pink-50 to-rose-50 hover:from-pink-100 hover:to-rose-100 text-pink-700 px-4 py-3 rounded-xl border border-pink-200 transition-all hover:shadow-md text-left">
                    <i class="fab fa-tiktok mr-2 text-pink-500"></i>
                    Konten TikTok Viral
                </button>
            </div>
        </div>
    </div>

    <!-- Results Area -->
    @if(count($generatedContents) > 0)
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-sparkles mr-2"></i> Hasil Generate
                    </h3>
                    <p class="text-sm text-gray-500">{{ count($generatedContents) }} hasil ditemukan</p>
                </div>
            </div>

            <!-- NEW: Advanced Metrics Header -->
            @if(count($generatedContents) > 0)
                <div class="mb-6 bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-6 border border-blue-200">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-800">
                            <i class="fas fa-chart-line mr-2 text-blue-600"></i> Advanced Content Analysis
                        </h3>
                        <div class="flex items-center space-x-2">
                            @if($trendingStatus === 'trending')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700">
                                    <i class="fas fa-fire mr-1"></i> TRENDING MODE
                                </span>
                            @endif
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">
                                <i class="fas fa-check-circle mr-1"></i> {{ count($generatedContents) }} UNIQUE Contents
                            </span>
                        </div>
                    </div>
                    
                    <!-- Metrics Overview -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-white rounded-xl p-4 text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ count(array_filter($keywordMatches, fn($score) => $score >= 90)) }}</div>
                            <div class="text-xs text-gray-600">High Keyword Match</div>
                        </div>
                        <div class="bg-white rounded-xl p-4 text-center">
                            <div class="text-2xl font-bold text-green-600">{{ count(array_filter($uniquenessScores, fn($score) => $score >= 80)) }}</div>
                            <div class="text-xs text-gray-600">Highly Unique</div>
                        </div>
                        <div class="bg-white rounded-xl p-4 text-center">
                            <div class="text-2xl font-bold text-purple-600">{{ count(array_filter($qualityMetrics, fn($score) => $score >= 80)) }}</div>
                            <div class="text-xs text-gray-600">Premium Quality</div>
                        </div>
                        <div class="bg-white rounded-xl p-4 text-center">
                            <div class="text-2xl font-bold text-orange-600">{{ count($generatedContents) }}</div>
                            <div class="text-xs text-gray-600">Total Generated</div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($generatedContents as $index => $content)
                    <div class="cursor-pointer group relative" wire:click="selectContent('{{ $content['id'] }}')">
                        <!-- Selection Indicator -->
                        <div class="absolute inset-0 rounded-2xl border-2 transition-colors {{ $selectedContentId === $content['id'] ? 'border-purple-500 bg-purple-50/10' : 'border-transparent group-hover:border-purple-200' }}"></div>
                        
                        <div class="bg-white rounded-2xl p-5 h-full flex flex-col shadow-sm hover:shadow-md transition-shadow">
                            <!-- NEW: Advanced Metrics Badges -->
                            <div class="mb-3 flex justify-between items-center">
                                <div class="flex space-x-2">
                                    <!-- Keyword Match Score -->
                                    @php
                                        $keywordScore = $keywordMatches[$index] ?? 100;
                                        $keywordColor = $keywordScore >= 90 ? 'bg-green-100 text-green-700' : ($keywordScore >= 70 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700');
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $keywordColor }}">
                                        <i class="fas fa-key mr-1"></i>{{ $keywordScore }}%
                                    </span>
                                    
                                    <!-- Uniqueness Score -->
                                    @php
                                        $uniquenessScore = $uniquenessScores[$index] ?? 0;
                                        $uniquenessColor = $uniquenessScore >= 80 ? 'bg-green-100 text-green-700' : ($uniquenessScore >= 60 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700');
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $uniquenessColor }}">
                                        <i class="fas fa-fingerprint mr-1"></i>{{ $uniquenessScore }}%
                                    </span>
                                    
                                    <!-- Quality Score -->
                                    @php
                                        $qualityScore = $qualityMetrics[$index] ?? 0;
                                        $qualityColor = $qualityScore >= 80 ? 'bg-purple-100 text-purple-700' : ($qualityScore >= 60 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700');
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $qualityColor }}">
                                        <i class="fas fa-star mr-1"></i>{{ $qualityScore }}%
                                    </span>
                                </div>
                            </div>

                            <!-- Selected Checkmark -->
                            @if($selectedContentId === $content['id'])
                                <div class="absolute top-4 right-4 bg-purple-500 text-white w-6 h-6 rounded-full flex items-center justify-center z-10">
                                    <i class="fas fa-check text-xs"></i>
                                </div>
                            @endif

                            <!-- Platform Badge -->
                            <div class="mb-3 flex justify-between items-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                    {{ $content['platform'] === 'tiktok' ? 'bg-pink-50 text-pink-600' : 'bg-purple-50 text-purple-600' }}">
                                    @if($content['platform'] === 'tiktok')
                                        <i class="fab fa-tiktok mr-1"></i> TikTok
                                    @else
                                        <i class="fab fa-instagram mr-1"></i> Instagram
                                    @endif
                                </span>
                                
                                <!-- Content Type -->
                                @php
                                    $typeColor = match($content['type'] ?? 'content') {
                                        'quote' => 'bg-yellow-50 text-yellow-600',
                                        'list' => 'bg-blue-50 text-blue-600',
                                        'caption' => 'bg-green-50 text-green-600',
                                        'script' => 'bg-indigo-50 text-indigo-600',
                                        default => 'bg-gray-50 text-gray-600',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $typeColor }}">
                                    {{ ucfirst($content['type'] ?? 'content') }}
                                </span>
                            </div>

                            <!-- Title - WAJIB ADA -->
                            <h4 class="font-bold text-lg text-gray-800 mb-3 line-clamp-2">
                                {{ $content['title'] ?? 'Konten ' . ($index + 1) }}
                            </h4>
                            
                            <!-- Main Content Preview -->
                            <div class="mb-4 flex-grow">
                                <div class="text-sm text-gray-600 whitespace-pre-line line-clamp-4">
                                    {{ $content['content'] ?? $content['description'] ?? 'No content' }}
                                </div>
                            </div>

                            <!-- Hashtags Preview -->
                            @if(isset($content['hashtags']) && !empty($content['hashtags']))
                                <div class="mt-auto pt-4 border-t border-gray-100">
                                    <p class="text-xs text-gray-500 mb-2">Hashtags:</p>
                                    <div class="flex flex-wrap gap-1">
                                        @php
                                            $tags = is_array($content['hashtags']) ? $content['hashtags'] : explode(' ', $content['hashtags']);
                                            $tags = array_slice(array_filter($tags), 0, 4);
                                        @endphp
                                        @foreach($tags as $tag)
                                            @if(!empty(trim($tag)))
                                                <span class="inline-block bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded">
                                                    {{ trim($tag) }}
                                                </span>
                                            @endif
                                        @endforeach
                                        @if(count($tags) < count(array_filter(is_array($content['hashtags']) ? $content['hashtags'] : explode(' ', $content['hashtags'] ?? ''))))
                                            <span class="text-xs text-gray-400">+{{ count(array_filter(is_array($content['hashtags']) ? $content['hashtags'] : explode(' ', $content['hashtags'] ?? ''))) - count($tags) }}</span>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="mt-auto pt-4 border-t border-gray-100">
                                    <p class="text-xs text-gray-400 italic">No hashtags</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Detail Modal untuk Selected Content -->
            @if($selectedContentId && isset($selectedContent))
                <div class="mt-8 glassmorphism rounded-2xl p-6 border-2 border-purple-200">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-800">
                            <i class="fas fa-info-circle mr-2 text-purple-600"></i> Detail Konten Terpilih
                        </h3>
                        <button wire:click="selectContent(null)" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <div class="space-y-6">
                        <!-- Platform & Type -->
                        <div class="flex gap-3">
                            <span class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium
                                {{ $selectedContent['platform'] === 'tiktok' ? 'bg-pink-50 text-pink-600' : 'bg-purple-50 text-purple-600' }}">
                                @if($selectedContent['platform'] === 'tiktok')
                                    <i class="fab fa-tiktok mr-2"></i> TikTok
                                @else
                                    <i class="fab fa-instagram mr-2"></i> Instagram
                                @endif
                            </span>
                            <span class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 text-gray-700">
                                <i class="fas fa-tag mr-2"></i> {{ ucfirst($selectedContent['type'] ?? 'content') }}
                            </span>
                            <span class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-blue-50 text-blue-700">
                                <i class="fas fa-file-alt mr-2"></i> {{ ucfirst($selectedContent['format'] ?? 'post') }}
                            </span>
                        </div>

                        <!-- Title -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-heading mr-1"></i> Judul
                            </label>
                            <div class="bg-white rounded-lg p-4 border border-gray-200">
                                <h4 class="text-lg font-bold text-gray-800">
                                    {{ $selectedContent['title'] ?? 'Tidak ada judul' }}
                                </h4>
                            </div>
                        </div>

                        <!-- Content -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-align-left mr-1"></i> Isi Konten
                            </label>
                            <div class="bg-white rounded-lg p-4 border border-gray-200">
                                <div class="text-gray-700 whitespace-pre-line leading-relaxed">
                                    {{ $selectedContent['content'] ?? $selectedContent['description'] ?? 'Tidak ada konten' }}
                                </div>
                            </div>
                        </div>

                        <!-- Description (jika ada) -->
                        @if(isset($selectedContent['description']) && !empty($selectedContent['description']) && $selectedContent['description'] !== $selectedContent['content'])
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-file-alt mr-1"></i> Deskripsi Tambahan
                                </label>
                                <div class="bg-white rounded-lg p-4 border border-gray-200">
                                    <div class="text-gray-600 whitespace-pre-line">
                                        {{ $selectedContent['description'] }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Hashtags -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-hashtag mr-1"></i> Hashtags
                            </label>
                            <div class="bg-white rounded-lg p-4 border border-gray-200">
                                @if(isset($selectedContent['hashtags']) && !empty($selectedContent['hashtags']))
                                    <div class="flex flex-wrap gap-2">
                                        @php
                                            $tags = is_array($selectedContent['hashtags']) 
                                                ? $selectedContent['hashtags'] 
                                                : explode(' ', $selectedContent['hashtags']);
                                            $tags = array_filter(array_map('trim', $tags));
                                        @endphp
                                        @foreach($tags as $tag)
                                            @if(!empty($tag))
                                                <span class="inline-block bg-purple-100 text-purple-700 text-sm px-3 py-1.5 rounded-lg font-medium">
                                                    {{ $tag }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-gray-400 italic">Tidak ada hashtags</p>
                                @endif
                            </div>
                        </div>

                        <!-- Metadata -->
                        <div class="pt-4 border-t border-gray-200">
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-500">Format:</span>
                                    <span class="ml-2 font-medium text-gray-700">{{ ucfirst($selectedContent['format'] ?? 'post') }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-500">Dibuat:</span>
                                    <span class="ml-2 font-medium text-gray-700">
                                        {{ isset($selectedContent['generated_at']) ? \Carbon\Carbon::parse($selectedContent['generated_at'])->format('d M Y H:i') : 'Baru saja' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Selected Content Actions -->
            @if($selectedContentId)
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center space-x-3">
                            <div class="bg-purple-100 text-purple-600 w-10 h-10 rounded-full flex items-center justify-center">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">Konten Terpilih</p>
                                <p class="text-xs text-gray-500">
                                    @if(isset($selectedContent['title']))
                                        {{ Str::limit($selectedContent['title'], 30) }}
                                    @elseif(isset($selectedContent['content']))
                                        {{ Str::limit($selectedContent['content'], 30) }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        
                        <div class="flex space-x-3">
                            <button wire:click="save('draft')" 
                                class="bg-white text-gray-700 border border-gray-300 px-5 py-2.5 rounded-xl font-medium hover:bg-gray-50 transition-colors flex items-center">
                                <i class="fas fa-save mr-2 text-gray-500"></i> Simpan Draft
                            </button>
                            <button wire:click="save('schedule')" 
                                class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-5 py-2.5 rounded-xl font-medium hover:from-purple-700 hover:to-pink-700 transition-colors flex items-center">
                                <i class="fas fa-calendar-plus mr-2"></i> Jadwalkan
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Empty State -->
    @if(count($generatedContents) === 0 && !$isGenerating)
        <div class="glassmorphism rounded-2xl p-12 text-center">
            <div class="max-w-md mx-auto">
                <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-r from-purple-100 to-pink-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-magic text-3xl text-purple-600"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Buat Konten dengan AI</h3>
                <p class="text-gray-600 mb-6">
                    Tulis permintaanmu, pilih platform, dan biarkan AI membuat konten kreatif untukmu dalam hitungan detik.
                </p>
                
                <div class="grid grid-cols-2 gap-4 text-left">
                    <div class="bg-white p-4 rounded-xl shadow-sm">
                        <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center mb-3">
                            <i class="fab fa-instagram"></i>
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-2">Instagram</h4>
                        <p class="text-sm text-gray-600">Caption, Carousel, Reels</p>
                    </div>
                    
                    <div class="bg-white p-4 rounded-xl shadow-sm">
                        <div class="w-10 h-10 bg-pink-100 text-pink-600 rounded-lg flex items-center justify-center mb-3">
                            <i class="fab fa-tiktok"></i>
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-2">TikTok</h4>
                        <p class="text-sm text-gray-600">Video, Trend, Sound</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Loading State -->
    @if($isGenerating)
        <div class="glassmorphism rounded-2xl p-12 text-center">
            <div class="max-w-md mx-auto">
                <div class="w-20 h-20 mx-auto mb-6">
                    <div class="relative w-full h-full">
                        <div class="absolute inset-0 border-4 border-purple-200 rounded-full"></div>
                        <div class="absolute inset-0 border-4 border-transparent border-t-purple-600 rounded-full animate-spin"></div>
                        <div class="absolute inset-4 flex items-center justify-center">
                            <i class="fas fa-robot text-2xl text-purple-600"></i>
                        </div>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">AI Sedang Membuat Konten...</h3>
                <p class="text-gray-600 mb-4">Tunggu sebentar, konten kreatifmu sedang dipersiapkan</p>
            </div>
        </div>
    @endif
</div>

@push('styles')
<style>
    .line-clamp-2 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }
    .line-clamp-4 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 4;
    }
    .glassmorphism {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
</style>
@endpush