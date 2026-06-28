<div>
    <!-- Flash Messages -->
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>
        </div>
    @endif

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
                    <select wire:model.live="platform" class="bg-white/70 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="all">Semua Platform</option>
                        <option value="tiktok">TikTok</option>
                        <option value="instagram">Instagram</option>
                    </select>

                    <!-- Status Filter -->
                    <select wire:model.live="status" class="bg-white/70 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="all">Semua Status</option>
                        <option value="draft">Draft</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="uploaded">Uploaded</option>
                    </select>

                    <!-- Date Filter -->
                    <input type="date" wire:model.live="date" class="bg-white/70 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('team.content.create') }}" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-300 flex items-center space-x-2">
                        <i class="fas fa-plus"></i>
                        <span>Schedule Content</span>
                    </a>
                    <a href="{{ route('team.content.export') }}?platform={{ $platform }}&status={{ $status }}&date={{ $date }}"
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

            @php
                // Build simple schedule grouping from $contents
                $schedules = [];
                $unscheduled = [];
                
                foreach($contents as $content) {
                    if($content->schedules->count() > 0) {
                        foreach($content->schedules as $schedule) {
                            $dateKey = $schedule->schedule_time->format('Y-m-d');
                            $schedules[$dateKey][] = ['content' => $content, 'schedule' => $schedule];
                        }
                    } else {
                        // Group by created_at date for unscheduled items
                        $dateKey = $content->created_at->format('Y-m-d');
                        $unscheduled[$dateKey][] = ['content' => $content, 'schedule' => null];
                    }
                }
                
                // Sort by date
                ksort($schedules);
                krsort($unscheduled); // Recent drafts first
            @endphp

            @if(count($schedules) > 0 || count($unscheduled) > 0)
                <div class="space-y-6">
                    @foreach($schedules as $dateKey => $daySchedules)
                        <div>
                            <h4 class="text-md font-semibold text-primary-800 mb-3 flex items-center">
                                <i class="fas fa-calendar-day mr-2 text-primary-600"></i>
                                {{ \Carbon\Carbon::parse($dateKey)->format('d F Y') }}
                            </h4>

                            <div class="space-y-3">
                                @foreach($daySchedules as $item)
                                    @php
                                        $content = $item['content'];
                                        $schedule = $item['schedule'];
                                    @endphp
                                    <div class="flex items-center justify-between p-4 bg-white/30 rounded-lg border border-white/50 hover:bg-white/50 transition duration-300">
                                        <div class="flex items-center space-x-4">
                                            {{-- Thumbnail or platform icon --}}
                                            <div class="w-28 h-20 rounded-lg overflow-hidden flex-shrink-0 bg-gray-100 flex items-center justify-center">
                                                @if($content->thumbnail)
                                                    <img src="{{ Storage::url($content->thumbnail) }}" alt="Thumbnail" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center {{ $content->platform === 'tiktok' ? 'bg-black text-white' : 'bg-gradient-to-r from-purple-500 to-pink-500 text-white' }}">
                                                        <i class="fab fa-{{ $content->platform }} text-2xl"></i>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="flex items-center space-x-3">
                                                <div class="flex-1">
                                                    <p class="font-medium text-primary-900">{{ $content->title }}</p>
                                                    <div class="flex items-center space-x-4 text-sm text-primary-600">
                                                        <span class="flex items-center">
                                                            <i class="fas fa-user mr-1"></i>
                                                            {{ $content->team->user->name ?? 'N/A' }}
                                                        </span>
                                                        <span class="flex items-center">
                                                            <i class="fas fa-clock mr-1"></i>
                                                            {{ $schedule ? $schedule->schedule_time->format('H:i') : '-' }}
                                                        </span>
                                                        <span class="flex items-center">
                                                            <i class="fas fa-tag mr-1"></i>
                                                            {{ $content->contentCategory->name ?? 'No Category' }}
                                                        </span>
                                                    </div>
                                                    
                                                    <!-- Content Ideas Preview -->
                                                    @if($content->content_ideas)
                                                        <div class="mt-2">
                                                            <p class="text-xs text-primary-700 bg-primary-50 px-2 py-1 rounded-full inline-block" title="{{ $content->content_ideas }}">
                                                                <i class="fas fa-lightbulb mr-1"></i>
                                                                {{ Str::limit($content->content_ideas, 50) }}
                                                            </p>
                                                        </div>
                                                    @endif
                                                    
                                                    <!-- Additional Images Preview -->
                                                    @if($content->contentImages && $content->contentImages->count() > 0)
                                                        <div class="mt-2 flex items-center space-x-1">
                                                            <i class="fas fa-images text-xs text-primary-600"></i>
                                                            <div class="flex space-x-1">
                                                                @foreach($content->contentImages->take(3) as $image)
                                                                    <div class="relative group">
                                                                        <img src="{{ asset('storage/' . $image->image_path) }}" 
                                                                             alt="Additional Image" 
                                                                             class="w-6 h-6 object-cover rounded border border-primary-200 cursor-pointer hover:opacity-80 transition duration-300"
                                                                             onclick="openImageDetail('{{ asset('storage/' . $image->image_path) }}', '{{ basename($image->image_path) }}', {{ $image->id }})">
                                                                        
                                                                        <!-- Download button -->
                                                                        <button type="button" 
                                                                                wire:click="downloadImage({{ $image->id }})"
                                                                                class="absolute -top-1 -right-1 w-3 h-3 bg-blue-600 hover:bg-blue-700 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300"
                                                                                title="Download">
                                                                            <i class="fas fa-download text-[8px]"></i>
                                                                        </button>
                                                                    </div>
                                                                @endforeach
                                                                @if($content->contentImages->count() > 3)
                                                                    <span class="text-xs text-primary-600 bg-primary-100 px-1 rounded">+{{ $content->contentImages->count() - 3 }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center space-x-3">
                                            <span class="px-3 py-1 text-sm rounded-full {{ $content->status === 'scheduled' ? 'bg-green-100 text-green-800' : ($content->status === 'draft' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                                {{ $this->getStatusLabel($content->status) }}
                                            </span>

                                            <div class="flex items-center space-x-2">
                                                <!-- WhatsApp Reminder Status -->
                                                @php
                                                    $reminders = $content->schedules->flatMap(function($schedule) { 
                                                        return $schedule->reminders; 
                                                    });
                                                    $hasPendingReminders = $reminders->where('status', 'pending')->count() > 0;
                                                    $hasFailedReminders = $reminders->where('status', 'failed')->count() > 0;
                                                    $hasSentReminders = $reminders->where('status', 'sent')->count() > 0;
                                                @endphp
                                                
                                                @if($hasPendingReminders)
                                                    <div class="relative group">
                                                        <button class="w-8 h-8 flex items-center justify-center text-orange-600 hover:text-orange-700 transition duration-300" title="WhatsApp Reminder Active">
                                                            <i class="fab fa-whatsapp"></i>
                                                            <span class="absolute -top-1 -right-1 w-3 h-3 bg-orange-500 rounded-full text-xs text-white flex items-center justify-center">{{ $reminders->where('status', 'pending')->count() }}</span>
                                                        </button>
                                                    </div>
                                                @elseif($hasFailedReminders)
                                                    <div class="relative group">
                                                        <button class="w-8 h-8 flex items-center justify-center text-red-600 hover:text-red-700 transition duration-300" title="WhatsApp Reminder Failed">
                                                            <i class="fab fa-whatsapp"></i>
                                                            <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full text-xs text-white flex items-center justify-center">!</span>
                                                        </button>
                                                    </div>
                                                @elseif($hasSentReminders)
                                                    <div class="relative group">
                                                        <button class="w-8 h-8 flex items-center justify-center text-green-600 hover:text-green-700 transition duration-300" title="WhatsApp Reminder Sent">
                                                            <i class="fab fa-whatsapp"></i>
                                                            <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-500 rounded-full text-xs text-white flex items-center justify-center">✓</span>
                                                        </button>
                                                    </div>
                                                @else
                                                    <div class="relative group">
                                                        <button onclick="openReminderSetup({{ $content->id }})" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-gray-600 transition duration-300" title="Setup WhatsApp Reminder">
                                                            <i class="fab fa-whatsapp"></i>
                                                        </button>
                                                    </div>
                                                @endif

                                                <!-- Quick Action Dropdown -->
                                                <div class="relative group">
                                                    <button type="button" class="w-8 h-8 flex items-center justify-center text-primary-600 hover:text-primary-700 transition duration-300" title="Quick Actions">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <div class="absolute right-0 top-full mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10">
                                                        <div class="py-1">
                                                            @php
                                                                $availableStatuses = $this->getAvailableStatuses($content->status);
                                                            @endphp
                                                            @if(count($availableStatuses) > 0)
                                                                @foreach($availableStatuses as $statusKey => $statusLabel)
                                                                    <button wire:click="updateContentStatus({{ $content->id }}, '{{ $statusKey }}')"
                                                                        wire:loading.attr="disabled"
                                                                        wire:loading.class="opacity-50 cursor-not-allowed"
                                                                        class="w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 transition duration-200 flex items-center space-x-2">
                                                                        <span wire:loading.remove wire:target="updateContentStatus">Update ke {{ $statusLabel }}</span>
                                                                        <span wire:loading wire:target="updateContentStatus">Updating...</span>
                                                                    </button>
                                                                @endforeach
                                                            @endif
                                                            
                                                            @if($hasPendingReminders || $hasFailedReminders)
                                                                <button wire:click="showReminderStatus({{ $content->id }})"
                                                                    wire:loading.attr="disabled"
                                                                    class="w-full px-4 py-2 text-left text-sm text-orange-700 hover:bg-orange-50 transition duration-200 flex items-center space-x-2">
                                                                    <i class="fab fa-whatsapp"></i>
                                                                    <span>Lihat Status Reminder</span>
                                                                </button>
                                                            @endif
                                                            
                                                            @if(!$hasPendingReminders && !$hasSentReminders)
                                                                <button wire:click="setupQuickReminder({{ $content->id }})"
                                                                    wire:loading.attr="disabled"
                                                                    class="w-full px-4 py-2 text-left text-sm text-green-700 hover:bg-green-50 transition duration-200 flex items-center space-x-2">
                                                                    <i class="fab fa-whatsapp"></i>
                                                                    <span>Setup Quick Reminder</span>
                                                                </button>
                                                            @endif
                                                            
                                                            @if(count($availableStatuses) == 0 && !$hasPendingReminders && !$hasSentReminders)
                                                                <div class="px-4 py-2 text-sm text-gray-500">
                                                                    Tidak ada aksi yang tersedia
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <a href="{{ route('team.content.edit', $content->id) }}" class="w-8 h-8 flex items-center justify-center text-primary-600 hover:text-primary-700 transition duration-300" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @php
                                                    $videoUrls = $content->contentMedia->filter(function($m){ return $m->filesMedia && $m->filesMedia->type === 'video'; })->map(function($m){ return Storage::url($m->filesMedia->path); })->values()->all();
                                                @endphp
                                                    <!-- Preview Content Button -->
                                                    <button type="button" onclick="openContentModal({{ $content->id }})" title="Preview Content" class="w-8 h-8 flex items-center justify-center text-primary-600 hover:text-primary-700 transition duration-300">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    
                                                    @if(count($videoUrls) > 0)
                                                        <button type="button" data-media='@json($videoUrls)' onclick="openMediaModal(this)" title="Preview Video" class="w-8 h-8 flex items-center justify-center text-primary-600 hover:text-primary-700 transition duration-300">
                                                            <i class="fas fa-play"></i>
                                                        </button>
                                                    @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    @if(count($unscheduled) > 0)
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

                                                <div class="flex-1">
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
                                                    
                                                    <!-- Content Ideas Preview -->
                                                    @if($content->content_ideas)
                                                        <div class="mt-2">
                                                            <p class="text-xs text-primary-700 bg-primary-50 px-2 py-1 rounded-full inline-block" title="{{ $content->content_ideas }}">
                                                                <i class="fas fa-lightbulb mr-1"></i>
                                                                {{ Str::limit($content->content_ideas, 50) }}
                                                            </p>
                                                        </div>
                                                    @endif
                                                    
                                                    <!-- Additional Images Preview -->
                                                    @if($content->contentImages && $content->contentImages->count() > 0)
                                                        <div class="mt-2 flex items-center space-x-1">
                                                            <i class="fas fa-images text-xs text-primary-600"></i>
                                                            <div class="flex space-x-1">
                                                                @foreach($content->contentImages->take(3) as $image)
                                                                    <div class="relative group">
                                                                        <img src="{{ asset('storage/' . $image->image_path) }}" 
                                                                             alt="Additional Image" 
                                                                             class="w-6 h-6 object-cover rounded border border-primary-200 cursor-pointer hover:opacity-80 transition duration-300"
                                                                             onclick="openImageDetail('{{ asset('storage/' . $image->image_path) }}', '{{ basename($image->image_path) }}', {{ $image->id }})">
                                                                        
                                                                        <!-- Download button -->
                                                                        <button type="button" 
                                                                                wire:click="downloadImage({{ $image->id }})"
                                                                                class="absolute -top-1 -right-1 w-3 h-3 bg-blue-600 hover:bg-blue-700 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300"
                                                                                title="Download">
                                                                            <i class="fas fa-download text-[8px]"></i>
                                                                        </button>
                                                                    </div>
                                                                @endforeach
                                                                @if($content->contentImages->count() > 3)
                                                                    <span class="text-xs text-primary-600 bg-primary-100 px-1 rounded">+{{ $content->contentImages->count() - 3 }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="flex items-center space-x-3">
                                                <span class="px-3 py-1 text-sm rounded-full {{ $content->status === 'scheduled' ? 'bg-green-100 text-green-800' : ($content->status === 'draft' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                                    {{ $this->getStatusLabel($content->status) }}
                                                </span>

                                                <div class="flex items-center space-x-2">
                                                    <!-- WhatsApp Reminder Status -->
                                                    @php
                                                        $reminders = $content->schedules->flatMap(function($schedule) { 
                                                            return $schedule->reminders; 
                                                        });
                                                        $hasPendingReminders = $reminders->where('status', 'pending')->count() > 0;
                                                        $hasFailedReminders = $reminders->where('status', 'failed')->count() > 0;
                                                        $hasSentReminders = $reminders->where('status', 'sent')->count() > 0;
                                                    @endphp
                                                    
                                                    @if($hasPendingReminders)
                                                        <div class="relative group">
                                                            <button class="w-8 h-8 flex items-center justify-center text-orange-600 hover:text-orange-700 transition duration-300" title="WhatsApp Reminder Active">
                                                                <i class="fab fa-whatsapp"></i>
                                                                <span class="absolute -top-1 -right-1 w-3 h-3 bg-orange-500 rounded-full text-xs text-white flex items-center justify-center">{{ $reminders->where('status', 'pending')->count() }}</span>
                                                            </button>
                                                        </div>
                                                    @elseif($hasFailedReminders)
                                                        <div class="relative group">
                                                            <button class="w-8 h-8 flex items-center justify-center text-red-600 hover:text-red-700 transition duration-300" title="WhatsApp Reminder Failed">
                                                                <i class="fab fa-whatsapp"></i>
                                                                <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full text-xs text-white flex items-center justify-center">!</span>
                                                            </button>
                                                        </div>
                                                    @elseif($hasSentReminders)
                                                        <div class="relative group">
                                                            <button class="w-8 h-8 flex items-center justify-center text-green-600 hover:text-green-700 transition duration-300" title="WhatsApp Reminder Sent">
                                                                <i class="fab fa-whatsapp"></i>
                                                                <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-500 rounded-full text-xs text-white flex items-center justify-center">✓</span>
                                                            </button>
                                                        </div>
                                                    @else
                                                        <div class="relative group">
                                                            <button onclick="openReminderSetup({{ $content->id }})" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-gray-600 transition duration-300" title="Setup WhatsApp Reminder">
                                                                <i class="fab fa-whatsapp"></i>
                                                            </button>
                                                        </div>
                                                    @endif

                                                    <!-- Quick Action Dropdown -->
                                                    <div class="relative group">
                                                        <button type="button" class="w-8 h-8 flex items-center justify-center text-primary-600 hover:text-primary-700 transition duration-300" title="Quick Actions">
                                                            <i class="fas fa-ellipsis-v"></i>
                                                        </button>
                                                        <div class="absolute right-0 top-full mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10">
                                                            <div class="py-1">
                                                                @php
                                                                    $availableStatuses = $this->getAvailableStatuses($content->status);
                                                                @endphp
                                                                @if(count($availableStatuses) > 0)
                                                                    @foreach($availableStatuses as $statusKey => $statusLabel)
                                                                        <button wire:click="updateContentStatus({{ $content->id }}, '{{ $statusKey }}')"
                                                                            wire:loading.attr="disabled"
                                                                            wire:loading.class="opacity-50 cursor-not-allowed"
                                                                            class="w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100 transition duration-200 flex items-center space-x-2">
                                                                            <span wire:loading.remove wire:target="updateContentStatus">Update ke {{ $statusLabel }}</span>
                                                                            <span wire:loading wire:target="updateContentStatus">Updating...</span>
                                                                        </button>
                                                                    @endforeach
                                                                @endif
                                                                
                                                                @if($hasPendingReminders || $hasFailedReminders)
                                                                    <button wire:click="showReminderStatus({{ $content->id }})"
                                                                        wire:loading.attr="disabled"
                                                                        class="w-full px-4 py-2 text-left text-sm text-orange-700 hover:bg-orange-50 transition duration-200 flex items-center space-x-2">
                                                                        <i class="fab fa-whatsapp"></i>
                                                                        <span>Lihat Status Reminder</span>
                                                                    </button>
                                                                @endif
                                                                
                                                                @if(!$hasPendingReminders && !$hasSentReminders)
                                                                    <button wire:click="setupQuickReminder({{ $content->id }})"
                                                                        wire:loading.attr="disabled"
                                                                        class="w-full px-4 py-2 text-left text-sm text-green-700 hover:bg-green-50 transition duration-200 flex items-center space-x-2">
                                                                        <i class="fab fa-whatsapp"></i>
                                                                        <span>Setup Quick Reminder</span>
                                                                    </button>
                                                                @endif
                                                                
                                                                @if(count($availableStatuses) == 0 && !$hasPendingReminders && !$hasSentReminders)
                                                                    <div class="px-4 py-2 text-sm text-gray-500">
                                                                        Tidak ada aksi yang tersedia
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <a href="{{ route('team.content.edit', $content->id) }}" class="w-8 h-8 flex items-center justify-center text-primary-600 hover:text-primary-700 transition duration-300" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @php
                                                        $videoUrls = $content->contentMedia->filter(function($m){ return $m->filesMedia && $m->filesMedia->type === 'video'; })->map(function($m){ return Storage::url($m->filesMedia->path); })->values()->all();
                                                    @endphp
                                                    <!-- Preview Content Button -->
                                                    <button type="button" onclick="openContentModal({{ $content->id }})" title="Preview Content" class="w-8 h-8 flex items-center justify-center text-primary-600 hover:text-primary-700 transition duration-300">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    
                                                    @if(count($videoUrls) > 0)
                                                        <button type="button" data-media='@json($videoUrls)' onclick="openMediaModal(this)" title="Preview Video" class="w-8 h-8 flex items-center justify-center text-primary-600 hover:text-primary-700 transition duration-300">
                                                            <i class="fas fa-play"></i>
                                                        </button>
                                                    @endif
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
                    <p class="text-lg">Belum ada jadwal konten untuk filter ini</p>
                    <p class="text-sm">Silakan ubah filter atau buat konten baru</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Media Modal -->
    <div id="mediaModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg overflow-hidden max-w-3xl w-full mx-4">
            <div class="flex items-center justify-between p-4 border-b">
                <h3 class="font-semibold">Preview Media</h3>
                <button type="button" onclick="closeMediaModal()" class="text-gray-600 hover:text-gray-800">✕</button>
            </div>
            <div id="mediaModalBody" class="p-4 space-y-4 max-h-[70vh] overflow-auto">
                <!-- Video elements will be injected here -->
            </div>
        </div>
    </div>

    <!-- Content Preview Modal -->
    <div id="contentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg overflow-hidden max-w-5xl w-full mx-4 max-h-[90vh]">
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-xl font-bold text-primary-900">Preview Konten</h3>
                <button type="button" onclick="closeContentModal()" class="text-gray-600 hover:text-gray-800 text-2xl">✕</button>
            </div>
            <div id="contentModalBody" class="p-6 space-y-6 max-h-[calc(90vh-120px)] overflow-auto">
                <!-- Content details will be injected here -->
            </div>
        </div>
    </div>

    <!-- Image Detail Modal -->
    <div id="imageDetailModal" class="fixed inset-0 bg-black bg-opacity-75 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg overflow-hidden max-w-4xl w-full mx-4 max-h-[90vh]">
            <div class="flex items-center justify-between p-4 border-b">
                <div>
                    <h3 class="font-semibold text-gray-900" id="imageDetailTitle">Detail Gambar</h3>
                    <p class="text-sm text-gray-600" id="imageDetailInfo"></p>
                </div>
                <div class="flex items-center space-x-2">
                    <button type="button" onclick="downloadCurrentImage()" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm flex items-center space-x-1" id="imageDownloadBtn">
                        <i class="fas fa-download"></i>
                        <span>Download</span>
                    </button>
                    <button type="button" onclick="closeImageDetailModal()" class="text-gray-600 hover:text-gray-800 text-2xl">✕</button>
                </div>
            </div>
            <div class="p-4">
                <div class="text-center">
                    <img id="imageDetailSrc" src="" alt="Image Detail" class="max-w-full max-h-[70vh] mx-auto rounded-lg shadow-lg">
                </div>
            </div>
        </div>
    </div>

    <!-- WhatsApp Reminder Setup Modal -->
    <div id="reminderSetupModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg overflow-hidden max-w-2xl w-full mx-4 max-h-[90vh]">
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-xl font-bold text-primary-900">Setup WhatsApp Reminder</h3>
                <button type="button" onclick="closeReminderSetupModal()" class="text-gray-600 hover:text-gray-800 text-2xl">✕</button>
            </div>
            <div class="p-6 space-y-6 max-h-[calc(90vh-120px)] overflow-auto">
                <form id="reminderSetupForm">
                    <input type="hidden" id="setupContentId" value="">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor WhatsApp</label>
                        
                        @if(auth()->user()->whatsapp_number)
                            <!-- Show profile number usage when user has WhatsApp number -->
                            <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-green-800">
                                            <i class="fas fa-check-circle mr-2"></i>
                                            Menggunakan nomor dari profile
                                        </p>
                                        <p class="text-sm text-green-700 font-mono">{{ auth()->user()->whatsapp_number }}</p>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button type="button" onclick="updateWhatsAppNumber()" 
                                                class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded text-xs flex items-center space-x-1">
                                            <i class="fas fa-edit"></i>
                                            <span>Update</span>
                                        </button>
                                        <button type="button" onclick="openProfilePage()" 
                                                class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs flex items-center space-x-1">
                                            <i class="fas fa-user"></i>
                                            <span>Profile</span>
                                        </button>
                                    </div>
                                </div>
                                <p class="text-xs text-green-600 mt-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Nomor ini akan digunakan untuk semua reminder WhatsApp otomatis.
                                </p>
                            </div>
                            
                            <!-- Hidden input to maintain form structure but with profile number -->
                            <input type="hidden" id="phoneNumber" value="{{ auth()->user()->whatsapp_number }}">
                        @else
                            <!-- Show input field when user doesn't have WhatsApp number -->
                            <div class="bg-orange-50 border border-orange-200 rounded-lg p-3 mb-3">
                                <p class="text-sm text-orange-800">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    Nomor WhatsApp belum diset di profile Anda.
                                </p>
                            </div>
                            
                            <div class="flex items-center space-x-2">
                                <input type="tel" id="phoneNumber" placeholder="+6281234567890" 
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <button type="button" onclick="openProfilePage()" 
                                        class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm flex items-center space-x-1">
                                    <i class="fas fa-user-plus"></i>
                                    <span>Set di Profile</span>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">
                                Silakan set nomor WhatsApp di profile Anda untuk penggunaan yang lebih mudah.
                            </p>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Waktu Reminder</label>
                        <select id="reminderTime" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="5">5 menit sebelum jadwal</option>
                            <option value="15">15 menit sebelum jadwal</option>
                            <option value="30">30 menit sebelum jadwal</option>
                            <option value="60">1 jam sebelum jadwal</option>
                            <option value="120">2 jam sebelum jadwal</option>
                            <option value="180">3 jam sebelum jadwal</option>
                            <option value="360">6 jam sebelum jadwal</option>
                            <option value="720">12 jam sebelum jadwal</option>
                            <option value="1440">1 hari sebelum jadwal</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Pilih kapan Anda ingin menerima reminder sebelum jadwal konten</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pesan Custom (Opsional)</label>
                        <textarea id="customMessage" rows="3" placeholder="Pesan reminder tambahan..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"></textarea>
                        <p class="text-xs text-gray-500 mt-1">Akan ditambahkan ke pesan reminder otomatis</p>
                    </div>

                    <div class="flex items-center space-x-2">
                        <input type="checkbox" id="enableQuickReminder" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                        <label for="enableQuickReminder" class="text-sm text-gray-700">Aktifkan quick reminder untuk konten serupa</label>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4 border-t">
                        <button type="button" onclick="closeReminderSetupModal()" 
                                class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition duration-300">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition duration-300 flex items-center space-x-2">
                            <i class="fab fa-whatsapp"></i>
                            <span>Setup Reminder</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- WhatsApp Reminder Status Modal -->
    <div id="reminderStatusModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg overflow-hidden max-w-3xl w-full mx-4 max-h-[90vh]">
            <div class="flex items-center justify-between p-6 border-b">
                <h3 class="text-xl font-bold text-primary-900">Status WhatsApp Reminder</h3>
                <button type="button" onclick="closeReminderStatusModal()" class="text-gray-600 hover:text-gray-800 text-2xl">✕</button>
            </div>
            <div class="p-6 space-y-6 max-h-[calc(90vh-120px)] overflow-auto">
                <div id="reminderStatusContent">
                    <!-- Content will be loaded here via Livewire -->
                    <div class="text-center py-8">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600 mx-auto"></div>
                        <p class="mt-4 text-gray-600">Memuat status reminder...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function openMediaModal(button) {
    let data = button.getAttribute('data-media');
    let urls = [];
    try {
        urls = JSON.parse(data || '[]');
    } catch(e) {
        urls = [];
    }

    const body = document.getElementById('mediaModalBody');
    body.innerHTML = '';

    if (!urls || urls.length === 0) {
        body.innerHTML = '<p class="text-sm text-gray-600">Tidak ada video untuk ditampilkan.</p>';
    } else {
        urls.forEach(u => {
            const wrap = document.createElement('div');
            wrap.className = 'w-full';
            const video = document.createElement('video');
            video.src = u;
            video.controls = true;
            video.className = 'w-full rounded-lg';
            wrap.appendChild(video);
            body.appendChild(wrap);
        });
    }

    const modal = document.getElementById('mediaModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeMediaModal() {
    const modal = document.getElementById('mediaModal');
    modal.classList.remove('flex');
    modal.classList.add('hidden');
    const body = document.getElementById('mediaModalBody');
    // pause any playing videos
    body.querySelectorAll('video').forEach(v => { try { v.pause(); v.currentTime = 0; } catch(e){} });
    body.innerHTML = '';
}

// close modal on background click
document.addEventListener('click', function(e) {
    const mediaModal = document.getElementById('mediaModal');
    const contentModal = document.getElementById('contentModal');
    const imageDetailModal = document.getElementById('imageDetailModal');
    
    if (!mediaModal.classList.contains('hidden') && e.target === mediaModal) {
        closeMediaModal();
    }
    
    if (!contentModal.classList.contains('hidden') && e.target === contentModal) {
        closeContentModal();
    }
    
    if (!imageDetailModal.classList.contains('hidden') && e.target === imageDetailModal) {
        closeImageDetailModal();
    }
});

// Content Preview Modal Functions
function openContentModal(contentId) {
    // Use Livewire to fetch and display content details
    window.Livewire.find(@this.__instance.id).call('showContentPreview', contentId);
}

function closeContentModal() {
    const modal = document.getElementById('contentModal');
    modal.classList.remove('flex');
    modal.classList.add('hidden');
    const body = document.getElementById('contentModalBody');
    body.innerHTML = '';
}

// Image Detail Modal Functions
function openImageDetail(imageSrc, fileName, imageId) {
    const modal = document.getElementById('imageDetailModal');
    const imageElement = document.getElementById('imageDetailSrc');
    const titleElement = document.getElementById('imageDetailTitle');
    const infoElement = document.getElementById('imageDetailInfo');
    const downloadBtn = document.getElementById('imageDownloadBtn');
    
    // Set image source
    imageElement.src = imageSrc;
    
    // Set title and info
    titleElement.textContent = fileName;
    infoElement.textContent = 'ID: ' + imageId + ' | Klik untuk zoom';
    
    // Store image ID for download functionality
    downloadBtn.setAttribute('data-image-id', imageId);
    downloadBtn.setAttribute('data-file-name', fileName);
    
    // Show modal
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Add zoom functionality on double click
    imageElement.onclick = function() {
        toggleImageZoom(imageElement);
    };
}

function closeImageDetailModal() {
    const modal = document.getElementById('imageDetailModal');
    const imageElement = document.getElementById('imageDetailSrc');
    
    modal.classList.remove('flex');
    modal.classList.add('hidden');
    
    // Reset zoom
    imageElement.classList.remove('scale-150');
    imageElement.style.cursor = 'default';
    
    // Clear src
    imageElement.src = '';
}

function toggleImageZoom(imageElement) {
    if (imageElement.classList.contains('scale-150')) {
        imageElement.classList.remove('scale-150');
        imageElement.style.cursor = 'zoom-in';
    } else {
        imageElement.classList.add('scale-150');
        imageElement.style.cursor = 'zoom-out';
    }
}

function downloadCurrentImage() {
    const downloadBtn = document.getElementById('imageDownloadBtn');
    const imageId = downloadBtn.getAttribute('data-image-id');
    
    if (imageId) {
        // Use Livewire to download the image
        window.Livewire.find(@this.__instance.id).call('downloadImage', parseInt(imageId));
    }
}

// Listen for Livewire events
document.addEventListener('livewire:initialized', function () {
    Livewire.on('showContentModal', (data) => {
        console.log('ShowContentModal event received:', data);
        const body = document.getElementById('contentModalBody');
        
        if (data && data.html) {
            body.innerHTML = data.html;
        } else {
            body.innerHTML = '<div class="text-center text-red-600"><p>Error: No content data received</p></div>';
        }
        
        const modal = document.getElementById('contentModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    });
});

// Also listen for the event in a different way as fallback
window.addEventListener('showContentModal', function(event) {
    console.log('Alternative event listener:', event.detail);
    const body = document.getElementById('contentModalBody');
    const data = event.detail;
    
    if (data && data.html) {
        body.innerHTML = data.html;
    } else {
        body.innerHTML = '<div class="text-center text-red-600"><p>Error: No content data received</p></div>';
    }
    
    const modal = document.getElementById('contentModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
});

// WhatsApp Reminder Modal Functions
function openReminderSetup(contentId) {
    const modal = document.getElementById('reminderSetupModal');
    const contentIdInput = document.getElementById('setupContentId');
    
    contentIdInput.value = contentId;
    
    // Reset form
    document.getElementById('phoneNumber').value = '';
    document.getElementById('reminderTime').value = '60';
    document.getElementById('customMessage').value = '';
    document.getElementById('enableQuickReminder').checked = false;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeReminderSetupModal() {
    const modal = document.getElementById('reminderSetupModal');
    modal.classList.remove('flex');
    modal.classList.add('hidden');
}

function openReminderStatusModal() {
    const modal = document.getElementById('reminderStatusModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeReminderStatusModal() {
    const modal = document.getElementById('reminderStatusModal');
    modal.classList.remove('flex');
    modal.classList.add('hidden');
}

// Handle reminder setup form submission
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('reminderSetupForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const contentId = document.getElementById('setupContentId').value;
            const phoneNumberInput = document.getElementById('phoneNumber');
            const reminderTime = document.getElementById('reminderTime').value;
            const customMessage = document.getElementById('customMessage').value;
            const enableQuickReminder = document.getElementById('enableQuickReminder').checked;
            
            // Get phone number value
            const phoneNumber = phoneNumberInput.value;
            
            // Check if user has WhatsApp number in profile or needs to set it
            if (!phoneNumber || phoneNumber.trim() === '') {
                // Check if user has WhatsApp number in profile
                const profileNumber = '{{ auth()->user()->whatsapp_number ?? "" }}';
                if (!profileNumber) {
                    alert('Nomor WhatsApp belum diset di profile. Silakan set nomor WhatsApp di profile terlebih dahulu.');
                    return;
                }
            }
            
            // Validate phone number format if provided
            if (phoneNumber && !phoneNumber.match(/^\+\d{10,15}$/)) {
                alert('Format nomor WhatsApp tidak valid. Gunakan format internasional (contoh: +6281234567890)');
                return;
            }
            
            // Use Livewire to setup reminder
            const livewireComponent = window.Livewire.find(@this.__instance.id);
            if (livewireComponent) {
                livewireComponent.call('setupWhatsAppReminder', {
                    contentId: parseInt(contentId),
                    phoneNumber: phoneNumber,
                    reminderTime: parseInt(reminderTime),
                    customMessage: customMessage,
                    enableQuickReminder: enableQuickReminder
                }).then(() => {
                    closeReminderSetupModal();
                    // Show success message
                    if (typeof showFlashMessage === 'function') {
                        showFlashMessage('WhatsApp reminder berhasil disetup!', 'success');
                    }
                }).catch((error) => {
                    console.error('Error setting up reminder:', error);
                    alert('Gagal setup reminder. Mohon coba lagi.');
                });
            }
        });
    }
});

// Listen for reminder setup events
document.addEventListener('livewire:initialized', function () {
    Livewire.on('showReminderStatusModal', (data) => {
        console.log('ShowReminderStatusModal event received:', data);
        const content = document.getElementById('reminderStatusContent');
        
        if (data && data.html) {
            content.innerHTML = data.html;
        } else {
            content.innerHTML = '<div class="text-center text-red-600"><p>Error: No reminder data received</p></div>';
        }
        
        openReminderStatusModal();
    });
    
    Livewire.on('showFlashMessage', (data) => {
        console.log('ShowFlashMessage event received:', data);
        if (data && data.message) {
            showFlashMessage(data.message, data.type || 'success');
        }
    });
});

// Alternative event listeners
window.addEventListener('showReminderStatusModal', function(event) {
    console.log('Alternative reminder status event listener:', event.detail);
    const content = document.getElementById('reminderStatusContent');
    const data = event.detail;
    
    if (data && data.html) {
        content.innerHTML = data.html;
    } else {
        content.innerHTML = '<div class="text-center text-red-600"><p>Error: No reminder data received</p></div>';
    }
    
    openReminderStatusModal();
});

// Flash message function
function showFlashMessage(message, type = 'success') {
    // Remove existing flash messages
    const existingFlash = document.querySelector('.flash-message');
    if (existingFlash) {
        existingFlash.remove();
    }
    
    const flashDiv = document.createElement('div');
    flashDiv.className = `flash-message fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transition-all duration-300 ${
        type === 'success' ? 'bg-green-100 border border-green-400 text-green-700' : 
        type === 'error' ? 'bg-red-100 border border-red-400 text-red-700' : 
        'bg-blue-100 border border-blue-400 text-blue-700'
    }`;
    
    const icon = type === 'success' ? 'fas fa-check-circle' : 
                type === 'error' ? 'fas fa-exclamation-circle' : 
                'fas fa-info-circle';
    
    flashDiv.innerHTML = `
        <div class="flex items-center">
            <i class="${icon} mr-2"></i>
            ${message}
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-lg">&times;</button>
        </div>
    `;
    
    document.body.appendChild(flashDiv);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (flashDiv.parentElement) {
            flashDiv.remove();
        }
    }, 5000);
}

// Function to update WhatsApp number
function updateWhatsAppNumber() {
    const phoneInput = document.getElementById('phoneNumber');
    const newNumber = phoneInput.value.trim();
    
    if (!newNumber) {
        showFlashMessage('Mohon masukkan nomor WhatsApp yang valid', 'error');
        return;
    }
    
    // Validate phone number format
    if (!newNumber.match(/^\+\d{10,15}$/)) {
        showFlashMessage('Format nomor tidak valid. Gunakan format internasional (contoh: +6281234567890)', 'error');
        return;
    }
    
    // Use Livewire to update WhatsApp number
    const livewireComponent = window.Livewire.find(@this.__instance.id);
    if (livewireComponent) {
        livewireComponent.call('updateWhatsAppNumber', newNumber)
            .then(() => {
                showFlashMessage('Nomor WhatsApp berhasil diperbarui!', 'success');
                // Refresh the page to update the UI
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            })
            .catch((error) => {
                console.error('Error updating WhatsApp number:', error);
                showFlashMessage('Gagal memperbarui nomor WhatsApp. Mohon coba lagi.', 'error');
            });
    }
}

// Function to open profile page
function openProfilePage() {
    window.open('/team/profile?edit=1', '_blank');
}
</script>
