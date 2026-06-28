@extends('layouts.dashboard')

@section('title', 'Scheduler - SocialManager')
@section('page-title', 'Scheduler')
@section('page-description', 'Kelola jadwal konten tim Anda')

@section('content')
    <div class="space-y-6">
        <!-- Header Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="glassmorphism rounded-2xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-primary-600 text-sm font-medium">Total Scheduled</p>
                        <p class="text-3xl font-bold text-primary-900">{{ $totalScheduled }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-calendar-check text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="glassmorphism rounded-2xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-primary-600 text-sm font-medium">Draft</p>
                        <p class="text-3xl font-bold text-primary-900">{{ $totalDraft }}</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-edit text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="glassmorphism rounded-2xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-primary-600 text-sm font-medium">Uploaded</p>
                        <p class="text-3xl font-bold text-primary-900">{{ $totalUploaded }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-cloud-upload-alt text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="glassmorphism rounded-2xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-primary-600 text-sm font-medium">Archived</p>
                        <p class="text-3xl font-bold text-primary-900">0</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-archive text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Actions -->
        <div class="glassmorphism rounded-2xl p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex flex-col sm:flex-row gap-4">
                    <!-- Platform Filter -->
                    <select name="platform"
                        class="bg-white/70 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="all" {{ $platform === 'all' ? 'selected' : '' }}>Semua Platform</option>
                        <option value="tiktok" {{ $platform === 'tiktok' ? 'selected' : '' }}>TikTok</option>
                        <option value="instagram" {{ $platform === 'instagram' ? 'selected' : '' }}>Instagram</option>
                    </select>

                    <!-- Status Filter -->
                    <select name="status"
                        class="bg-white/70 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="scheduled" {{ $status === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="uploaded" {{ $status === 'uploaded' ? 'selected' : '' }}>Uploaded</option>
                    </select>

                    <!-- Date Filter -->
                    <input type="date" name="date" value="{{ $date }}"
                        class="bg-white/70 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>

                <div class="flex gap-3">
                    <!-- Hapus tombol "Content Baru" untuk leader -->
                    <a href="{{ route('leader.scheduler.export') }}?platform={{ $platform }}&status={{ $status }}&date={{ $date }}"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-300 flex items-center space-x-2">
                        <i class="fas fa-download"></i>
                        <span>Export CSV</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Schedule Content -->
        <div class="glassmorphism rounded-2xl p-6">
            <h3 class="text-lg font-bold text-primary-900 mb-4">Jadwal Konten</h3>

            @if(count($schedules) > 0 || (isset($unscheduled) && count($unscheduled) > 0))
                <div class="space-y-6">
                    @foreach($schedules as $dateKey => $daySchedules)
                        <div>
                            <h4 class="text-md font-semibold text-primary-800 mb-3 flex items-center">
                                <i class="fas fa-calendar-day mr-2 text-primary-600"></i>
                                {{ $dateKey }}
                            </h4>

                            <div class="space-y-3">
                                @foreach($daySchedules as $item)
                                    @php
                                        $content = $item['content'];
                                        $schedule = $item['schedule'];
                                    @endphp
                                    <div class="flex items-center justify-between p-4 bg-white/30 rounded-lg border border-white/50 hover:bg-white/50 transition duration-300">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-28 h-20 rounded-lg overflow-hidden flex-shrink-0 bg-gray-100 flex items-center justify-center">
                                                @if($content->thumbnail)
                                                    <img src="{{ Storage::url($content->thumbnail) }}" alt="Thumbnail" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center {{ $content->platform === 'tiktok' ? 'bg-black text-white' : 'bg-gradient-to-r from-purple-500 to-pink-500 text-white' }}">
                                                        <i class="fab fa-{{ $content->platform }} text-2xl"></i>
                                                    </div>
                                                @endif
                                            </div>

                                            <div>
                                                <p class="font-medium text-primary-900">{{ $content->title }}</p>
                                                <div class="flex items-center space-x-4 text-sm text-primary-600">
                                                    <span class="flex items-center">
                                                        <i class="fas fa-user mr-1"></i>
                                                        {{ $content->team->user->name ?? 'N/A' }}
                                                    </span>
                                                    <span class="flex items-center">
                                                        <i class="fas fa-clock mr-1"></i>
                                                        {{ $schedule->schedule_time->format('H:i') }}
                                                    </span>
                                                    <span class="flex items-center">
                                                        <i class="fas fa-tag mr-1"></i>
                                                        {{ $content->contentCategory->name ?? 'No Category' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center space-x-3">
                                            <span class="px-3 py-1 text-sm rounded-full {{ $content->status === 'scheduled' ? 'bg-green-100 text-green-800' : ($content->status === 'draft' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                                {{ $content->status === 'scheduled' ? 'Terjadwal' : ($content->status === 'draft' ? 'Draft' : 'Uploaded') }}
                                            </span>

                                            <!-- VIEW-ONLY - Leader dapat melihat detail saja -->
                                            <div class="flex items-center space-x-2">
                                                <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">
                                                    View Only
                                                </span>
                                                <button onclick="showContentDetail({{ $content->id }})" class="text-blue-600 hover:text-blue-700 text-sm font-medium flex items-center">
                                                    <i class="fas fa-eye mr-1"></i> Detail
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    @if(isset($unscheduled) && count($unscheduled) > 0)
                        <div class="mt-8">
                            <h4 class="text-md font-semibold text-primary-800 mb-3 flex items-center">
                                <i class="fas fa-edit mr-2 text-primary-600"></i>
                                Unscheduled / Drafts
                            </h4>
                            <div class="space-y-3">
                                @foreach($unscheduled as $dateKey => $items)
                                    @foreach($items as $item)
                                        @php $content = $item['content']; @endphp
                                        <div class="flex items-center justify-between p-4 bg-white/30 rounded-lg border border-white/50 hover:bg-white/50 transition duration-300">
                                            <div class="flex items-center space-x-4">
                                                <div class="w-28 h-20 rounded-lg overflow-hidden flex-shrink-0 bg-gray-100 flex items-center justify-center">
                                                    @if($content->thumbnail)
                                                        <img src="{{ Storage::url($content->thumbnail) }}" alt="Thumbnail" class="w-full h-full object-cover">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center {{ $content->platform === 'tiktok' ? 'bg-black text-white' : 'bg-gradient-to-r from-purple-500 to-pink-500 text-white' }}">
                                                            <i class="fab fa-{{ $content->platform }} text-2xl"></i>
                                                        </div>
                                                    @endif
                                                </div>

                                                <div>
                                                    <p class="font-medium text-primary-900">{{ $content->title }}</p>
                                                    <div class="flex items-center space-x-4 text-sm text-primary-600">
                                                        <span class="flex items-center">
                                                            <i class="fas fa-user mr-1"></i>
                                                            {{ $content->team->user->name ?? 'N/A' }}
                                                        </span>
                                                        <span class="flex items-center">
                                                            <i class="fas fa-calendar-plus mr-1"></i>
                                                            {{ $content->created_at->format('d M Y') }}
                                                        </span>
                                                        <span class="flex items-center">
                                                            <i class="fas fa-tag mr-1"></i>
                                                            {{ $content->contentCategory->name ?? 'No Category' }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="flex items-center space-x-3">
                                                <span class="px-3 py-1 text-sm rounded-full {{ $content->status === 'scheduled' ? 'bg-green-100 text-green-800' : ($content->status === 'draft' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                                    {{ $content->status === 'scheduled' ? 'Terjadwal' : ($content->status === 'draft' ? 'Draft' : 'Uploaded') }}
                                                </span>

                                                <!-- VIEW-ONLY - Leader dapat melihat detail saja -->
                                                <div class="flex items-center space-x-2">
                                                    <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">
                                                        View Only
                                                    </span>
                                                    <button onclick="showContentDetail({{ $content->id }})" class="text-blue-600 hover:text-blue-700 text-sm font-medium flex items-center">
                                                        <i class="fas fa-eye mr-1"></i> Detail
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="text-center py-8 text-primary-600">
                    <i class="fas fa-calendar-times text-4xl mb-4"></i>
                    <p class="text-lg">Belum ada jadwal konten</p>
                    <p class="text-sm">Mulai dengan membuat konten baru</p>
                </div>
            @endif
        </div>

        <!-- Platform Performance -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="glassmorphism rounded-2xl p-6">
                <h3 class="text-lg font-bold text-primary-900 mb-4">Distribusi Platform</h3>
                <div class="flex items-center justify-center h-48">
                    @if($platformStats->count() > 0)
                        <div class="relative w-32 h-32">
                            @php
                                $tiktokCount = $platformStats->where('platform', 'tiktok')->first()->count ?? 0;
                                $instagramCount = $platformStats->where('platform', 'instagram')->first()->count ?? 0;
                                $total = $tiktokCount + $instagramCount;
                                $tiktokPercent = $total > 0 ? ($tiktokCount / $total) * 100 : 0;
                                $instagramPercent = $total > 0 ? ($instagramCount / $total) * 100 : 0;
                            @endphp
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-cyan-400 rounded-full"
                                style="clip-path: polygon(0 0, 100% 0, 100% {{ $tiktokPercent }}%, 0 {{ $tiktokPercent }}%);">
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full"
                                style="clip-path: polygon(0 {{ $tiktokPercent }}%, 100% {{ $tiktokPercent }}%, 100% 100%, 0 100%);">
                            </div>
                            <div class="absolute inset-8 bg-white rounded-full"></div>
                        </div>
                        <div class="ml-6 space-y-3">
                            <div class="flex items-center space-x-2">
                                <div class="w-4 h-4 bg-gradient-to-r from-blue-500 to-cyan-400 rounded"></div>
                                <span class="text-sm text-primary-700">TikTok ({{ round($tiktokPercent) }}%)</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-4 h-4 bg-gradient-to-r from-purple-500 to-pink-500 rounded"></div>
                                <span class="text-sm text-primary-700">Instagram ({{ round($instagramPercent) }}%)</span>
                            </div>
                        </div>
                    @else
                        <div class="text-center text-primary-600">
                            <i class="fas fa-chart-pie text-2xl mb-2"></i>
                            <p>Data tidak tersedia</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="glassmorphism rounded-2xl p-6">
                <h3 class="text-lg font-bold text-primary-900 mb-4">Status Konten</h3>
                <div class="space-y-4">
                    @php
                        $statuses = [
                            ['status' => 'Scheduled', 'count' => $totalScheduled, 'color' => 'green'],
                            ['status' => 'Draft', 'count' => $totalDraft, 'color' => 'yellow'],
                            ['status' => 'Uploaded', 'count' => $totalUploaded, 'color' => 'blue'],
                        ];
                        $totalAll = $totalScheduled + $totalDraft + $totalUploaded;
                    @endphp
                    @foreach($statuses as $stat)
                        @php
                            $percent = $totalAll > 0 ? ($stat['count'] / $totalAll) * 100 : 0;
                        @endphp
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-3 h-3 bg-{{ $stat['color'] }}-500 rounded-full"></div>
                                <span class="text-primary-700">{{ $stat['status'] }}</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-32 bg-gray-200 rounded-full h-2">
                                    <div class="bg-{{ $stat['color'] }}-500 h-2 rounded-full" style="width: {{ $percent }}%">
                                    </div>
                                </div>
                                <span class="text-primary-900 font-medium w-8 text-right">{{ $stat['count'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Content Detail Modal -->
    <div id="contentDetailModal" class="fixed inset-0 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeContentDetailModal()"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                            Detail Konten
                        </h3>
                        <button onclick="closeContentDetailModal()" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>

                    <div id="modal-content" class="mt-4">
                        <!-- Content will be loaded here via JavaScript -->
                        <div class="flex justify-center items-center h-32">
                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                            <span class="ml-3 text-gray-600">Loading...</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" onclick="closeContentDetailModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Show/hide schedule time based on status
        document.addEventListener('DOMContentLoaded', function () {
            const statusSelect = document.querySelector('select[name="status"]');
            if (statusSelect) {
                statusSelect.addEventListener('change', function () {
                    const scheduleTimeField = document.getElementById('scheduleTimeField');
                    if (this.value === 'scheduled') {
                        scheduleTimeField.classList.remove('hidden');
                    } else {
                        scheduleTimeField.classList.add('hidden');
                    }
                });
            }
        });

        // Function to show content detail
        async function showContentDetail(contentId) {
            try {
                // Show modal
                document.getElementById('contentDetailModal').classList.remove('hidden');
                document.getElementById('modal-content').innerHTML = `
                    <div class="flex justify-center items-center h-32">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                        <span class="ml-3 text-gray-600">Loading...</span>
                    </div>
                `;

                // Fetch content detail
                const response = await fetch(`/team/scheduler/${contentId}/detail`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Failed to fetch content detail');
                }

                const data = await response.json();

                // Format hashtags
                let hashtagsHtml = '';
                if (data.hashtags && data.hashtags.length > 0) {
                    hashtagsHtml = data.hashtags.map(tag => `<span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full mr-1">#${tag}</span>`).join('');
                } else {
                    hashtagsHtml = '<span class="text-gray-500 text-sm">Tidak ada hashtag</span>';
                }

                // Format images
                let imagesHtml = '';
                if (data.content_images && data.content_images.length > 0) {
                    imagesHtml = data.content_images.map(img => `
                        <div class="w-20 h-20 rounded-lg overflow-hidden">
                            <img src="${img.path}" alt="${img.file_name}" class="w-full h-full object-cover">
                        </div>
                    `).join('');
                } else {
                    imagesHtml = '<span class="text-gray-500 text-sm">Tidak ada gambar tambahan</span>';
                }

                // Format schedule time
                let scheduleHtml = '';
                if (data.schedule_time) {
                    const scheduleDate = new Date(data.schedule_time);
                    scheduleHtml = `
                        <div class="bg-green-50 p-3 rounded-lg">
                            <p class="text-sm text-green-800">
                                <i class="fas fa-calendar mr-2"></i>
                                Dijadwalkan: ${scheduleDate.toLocaleDateString('id-ID', { 
                                    weekday: 'long', 
                                    year: 'numeric', 
                                    month: 'long', 
                                    day: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit'
                                })}
                            </p>
                        </div>
                    `;
                } else {
                    scheduleHtml = '<div class="bg-yellow-50 p-3 rounded-lg"><p class="text-sm text-yellow-800"><i class="fas fa-edit mr-2"></i>Belum dijadwalkan</p></div>';
                }

                // Render content
                document.getElementById('modal-content').innerHTML = `
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Left Column -->
                        <div class="space-y-4">
                            <!-- Basic Info -->
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-gray-900 mb-3">Informasi Dasar</h4>
                                <div class="space-y-2">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-gray-600">Judul:</span>
                                        <span class="font-medium">${data.title}</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-gray-600">Platform:</span>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${data.platform === 'tiktok' ? 'bg-black text-white' : 'bg-gradient-to-r from-purple-500 to-pink-500 text-white'}">
                                            <i class="fab fa-${data.platform} mr-1"></i>
                                            ${data.platform.charAt(0).toUpperCase() + data.platform.slice(1)}
                                        </span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-gray-600">Status:</span>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${
                                            data.status === 'scheduled' ? 'bg-green-100 text-green-800' : 
                                            data.status === 'draft' ? 'bg-yellow-100 text-yellow-800' : 
                                            'bg-blue-100 text-blue-800'
                                        }">
                                            ${data.status === 'scheduled' ? 'Terjadwal' : 
                                              data.status === 'draft' ? 'Draft' : 
                                              'Uploaded'}
                                        </span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-gray-600">Kategori:</span>
                                        <span class="font-medium">${data.category_name}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-gray-900 mb-3">Deskripsi</h4>
                                <p class="text-gray-700 text-sm">${data.description || 'Tidak ada deskripsi'}</p>
                            </div>

                            <!-- Content Ideas -->
                            ${data.content_ideas ? `
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="font-semibold text-gray-900 mb-3">Ide Konten</h4>
                                    <div class="text-sm text-gray-700 prose prose-sm max-w-none">
                                        ${data.content_ideas}
                                    </div>
                                </div>
                            ` : ''}

                            <!-- Hashtags -->
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-gray-900 mb-3">Hashtags</h4>
                                <div class="flex flex-wrap gap-1">
                                    ${hashtagsHtml}
                                </div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-4">
                            <!-- Thumbnail -->
                            ${data.thumbnail ? `
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="font-semibold text-gray-900 mb-3">Thumbnail</h4>
                                    <img src="${data.thumbnail}" alt="Thumbnail" class="w-full h-48 object-cover rounded-lg">
                                </div>
                            ` : ''}

                            <!-- Schedule Info -->
                            ${scheduleHtml}

                            <!-- Additional Images -->
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-gray-900 mb-3">Gambar Tambahan</h4>
                                <div class="grid grid-cols-3 gap-2">
                                    ${imagesHtml}
                                </div>
                            </div>

                            <!-- Timestamps -->
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-gray-900 mb-3">Waktu</h4>
                                <div class="space-y-2 text-sm">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-gray-600">Dibuat:</span>
                                        <span>${new Date(data.created_at).toLocaleDateString('id-ID', { 
                                            year: 'numeric', 
                                            month: 'long', 
                                            day: 'numeric',
                                            hour: '2-digit',
                                            minute: '2-digit'
                                        })}</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-gray-600">Diupdate:</span>
                                        <span>${new Date(data.updated_at).toLocaleDateString('id-ID', { 
                                            year: 'numeric', 
                                            month: 'long', 
                                            day: 'numeric',
                                            hour: '2-digit',
                                            minute: '2-digit'
                                        })}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

            } catch (error) {
                console.error('Error loading content detail:', error);
                document.getElementById('modal-content').innerHTML = `
                    <div class="text-center py-8">
                        <i class="fas fa-exclamation-triangle text-red-500 text-3xl mb-4"></i>
                        <p class="text-red-600">Gagal memuat detail konten</p>
                        <p class="text-gray-500 text-sm mt-2">${error.message}</p>
                    </div>
                `;
            }
        }

        // Function to close content detail modal
        function closeContentDetailModal() {
            document.getElementById('contentDetailModal').classList.add('hidden');
        }

        // Close modal on Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeContentDetailModal();
            }
        });

    </script>
@endsection
