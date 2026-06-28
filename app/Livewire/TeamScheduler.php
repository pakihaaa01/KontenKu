<?php

namespace App\Livewire;

use App\Models\Content;
use App\Models\ContentCategory;
use App\Models\Team;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TeamScheduler extends Component
{
    public $platform = 'all';
    public $status = 'all';
    public $date = '';
    public $updatingContentId = null;

    protected $queryString = [
        'platform' => ['except' => 'all'],
        'status' => ['except' => 'all'],
        'date' => ['except' => ''],
    ];

    public function updateContentStatus($contentId, $newStatus)
    {
        try {
            $this->updatingContentId = $contentId;
            
            // Validate status
            $validStatuses = ['draft', 'scheduled', 'uploaded'];
            if (!in_array($newStatus, $validStatuses)) {
                session()->flash('error', 'Status tidak valid.');
                return;
            }

            $content = Content::where('id', $contentId)
                ->whereHas('team', function ($q) {
                    $q->where('user_id', Auth::id());
                })->first();

            if (!$content) {
                session()->flash('error', 'Konten tidak ditemukan.');
                return;
            }

            $content->update(['status' => $newStatus]);
            
            session()->flash('success', 'Status konten berhasil diperbarui.');
            
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan saat memperbarui status.');
        } finally {
            $this->updatingContentId = null;
        }
    }

    public function getAvailableStatuses($currentStatus)
    {
        $allStatuses = [
            'draft' => 'Draft',
            'scheduled' => 'Scheduled', 
            'uploaded' => 'Uploaded'
        ];

        // Return all statuses except current one
        return array_filter($allStatuses, function($key) use ($currentStatus) {
            return $key !== $currentStatus;
        }, ARRAY_FILTER_USE_KEY);
    }

    public function getStatusLabel($status)
    {
        $labels = [
            'draft' => 'Draft',
            'scheduled' => 'Terjadwal',
            'uploaded' => 'Uploaded'
        ];

        return $labels[$status] ?? $status;
    }

    /**
     * Update user's WhatsApp number
     */
    public function updateWhatsAppNumber($newNumber)
    {
        try {
            // Validate phone number format
            if (!preg_match('/^\+\d{10,15}$/', $newNumber)) {
                session()->flash('error', 'Format nomor WhatsApp tidak valid. Gunakan format internasional (contoh: +6281234567890)');
                return;
            }

            $user = Auth::user();
            $user->update(['whatsapp_number' => $newNumber]);

            session()->flash('success', 'Nomor WhatsApp berhasil diperbarui!');
            
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal memperbarui nomor WhatsApp. Mohon coba lagi.');
        }
    }

    /**
     * Setup WhatsApp reminder for content
     */
    public function setupWhatsAppReminder($data)
    {
        try {
            $contentId = $data['contentId'] ?? null;
            $phoneNumber = $data['phoneNumber'] ?? null;
            $reminderMinutes = $data['reminderTime'] ?? 30;
            $customMessage = $data['customMessage'] ?? '';
            $enableQuickReminder = $data['enableQuickReminder'] ?? false;

            if (!$contentId) {
                session()->flash('error', 'ID konten tidak valid.');
                return;
            }

            // Validate phone number
            if (!$phoneNumber || !preg_match('/^\+\d{10,15}$/', $phoneNumber)) {
                session()->flash('error', 'Nomor WhatsApp tidak valid.');
                return;
            }

            $user = Auth::user();
            $team = Team::where('user_id', $user->id)->firstOrFail();

            $content = Content::where('id', $contentId)
                ->where('team_id', $team->id)
                ->with('schedules')
                ->firstOrFail();

            if ($content->schedules->isEmpty()) {
                session()->flash('error', 'Konten belum memiliki jadwal. Silakan buat jadwal terlebih dahulu.');
                return;
            }

            // Update user's WhatsApp number
            $user->update(['whatsapp_number' => $phoneNumber]);

            // Create reminders for all schedules of this content
            $reminderCount = 0;
            foreach ($content->schedules as $schedule) {
                // Check if reminder already exists for this schedule
                $existingReminder = \App\Models\Reminder::where('schedule_id', $schedule->id)
                    ->where('reminder_minutes', $reminderMinutes)
                    ->first();

                if (!$existingReminder) {
                    \App\Models\Reminder::create([
                        'schedule_id' => $schedule->id,
                        'reminder_minutes' => $reminderMinutes,
                        'phone_number' => $phoneNumber,
                        'status' => 'pending',
                        'custom_message' => $customMessage
                    ]);
                    $reminderCount++;
                }
            }

            if ($reminderCount > 0) {
                session()->flash('success', "WhatsApp reminder berhasil disetup untuk {$reminderCount} jadwal konten!");
            } else {
                session()->flash('info', 'Reminder untuk jadwal ini sudah ada sebelumnya.');
            }

        } catch (\Exception $e) {
            session()->flash('error', 'Gagal setup reminder. Mohon coba lagi: ' . $e->getMessage());
        }
    }

    /**
     * Setup quick reminder using user's stored WhatsApp number
     */
    public function setupQuickReminder($contentId)
    {
        try {
            $user = Auth::user();
            
            if (!$user->whatsapp_number) {
                session()->flash('error', 'Nomor WhatsApp belum diset. Silakan setup nomor terlebih dahulu di reminder modal.');
                return;
            }

            $team = Team::where('user_id', $user->id)->firstOrFail();

            $content = Content::where('id', $contentId)
                ->where('team_id', $team->id)
                ->with('schedules')
                ->firstOrFail();

            if ($content->schedules->isEmpty()) {
                session()->flash('error', 'Konten belum memiliki jadwal. Silakan buat jadwal terlebih dahulu.');
                return;
            }

            // Use default reminder minutes from config
            $defaultMinutes = config('whatsapp.reminder.minutes_before', 30);

            $reminderCount = 0;
            foreach ($content->schedules as $schedule) {
                // Check if reminder already exists for this schedule
                $existingReminder = \App\Models\Reminder::where('schedule_id', $schedule->id)
                    ->where('reminder_minutes', $defaultMinutes)
                    ->first();

                if (!$existingReminder) {
                    \App\Models\Reminder::create([
                        'schedule_id' => $schedule->id,
                        'reminder_minutes' => $defaultMinutes,
                        'phone_number' => $user->whatsapp_number,
                        'status' => 'pending'
                    ]);
                    $reminderCount++;
                }
            }

            if ($reminderCount > 0) {
                session()->flash('success', "Quick reminder berhasil disetup untuk {$reminderCount} jadwal konten!");
            } else {
                session()->flash('info', 'Reminder untuk jadwal ini sudah ada sebelumnya.');
            }

        } catch (\Exception $e) {
            session()->flash('error', 'Gagal setup quick reminder. Mohon coba lagi.');
        }
    }

    /**
     * Show reminder status for content
     */
    public function showReminderStatus($contentId)
    {
        try {
            $user = Auth::user();
            $team = Team::where('user_id', $user->id)->firstOrFail();

            $content = Content::where('id', $contentId)
                ->where('team_id', $team->id)
                ->with([
                    'schedules.reminders',
                    'schedules'
                ])
                ->firstOrFail();

            // Generate HTML for reminder status modal
            $modalHtml = $this->generateReminderStatusHtml($content);
            
            // Dispatch event with proper Livewire 3 syntax
            $this->dispatch('showReminderStatusModal', html: $modalHtml);

        } catch (\Exception $e) {
            session()->flash('error', 'Gagal memuat status reminder.');
        }
    }

    private function generateReminderStatusHtml($content)
    {
        $statusHtml = '<div class="space-y-4">';
        
        if ($content->schedules->isEmpty()) {
            $statusHtml .= '<p class="text-gray-600">Konten ini belum memiliki jadwal.</p>';
        } else {
            foreach ($content->schedules as $schedule) {
                $scheduleDate = $schedule->schedule_time->format('d F Y, H:i');
                $reminders = $schedule->reminders;
                
                $statusHtml .= '<div class="border rounded-lg p-4 bg-gray-50">';
                $statusHtml .= '<h4 class="font-semibold text-gray-900 mb-2">';
                $statusHtml .= '<i class="fas fa-calendar-alt mr-2"></i>';
                $statusHtml .= "Jadwal: {$scheduleDate}";
                $statusHtml .= '</h4>';
                
                if ($reminders->isEmpty()) {
                    $statusHtml .= '<p class="text-gray-500 text-sm">Belum ada reminder yang disetup.</p>';
                } else {
                    $statusHtml .= '<div class="space-y-2">';
                    foreach ($reminders as $reminder) {
                        $statusIcon = match($reminder->status) {
                            'pending' => '<i class="fas fa-clock text-orange-500"></i>',
                            'sent' => '<i class="fas fa-check text-green-500"></i>',
                            'failed' => '<i class="fas fa-times text-red-500"></i>',
                            default => '<i class="fas fa-question text-gray-500"></i>'
                        };
                        
                        $statusText = match($reminder->status) {
                            'pending' => 'Menunggu',
                            'sent' => 'Terkirim',
                            'failed' => 'Gagal',
                            default => ucfirst($reminder->status)
                        };
                        
                        $reminderTime = \Carbon\Carbon::parse($schedule->schedule_time)
                            ->subMinutes($reminder->reminder_minutes)
                            ->format('d F Y, H:i');
                        
                        $statusHtml .= '<div class="flex items-center justify-between text-sm">';
                        $statusHtml .= '<div class="flex items-center space-x-2">';
                        $statusHtml .= $statusIcon;
                        $statusHtml .= "<span>{$reminder->reminder_minutes} menit sebelum ({$reminderTime})</span>";
                        $statusHtml .= '</div>';
                        $statusHtml .= "<span class=\"px-2 py-1 rounded-full text-xs bg-gray-200\">{$statusText}</span>";
                        $statusHtml .= '</div>';
                        
                        if ($reminder->custom_message) {
                            $statusHtml .= '<p class="text-xs text-gray-600 mt-1 italic">Custom: ' . e($reminder->custom_message) . '</p>';
                        }
                        
                        if ($reminder->error_message) {
                            $statusHtml .= '<p class="text-xs text-red-600 mt-1">Error: ' . e($reminder->error_message) . '</p>';
                        }
                    }
                    $statusHtml .= '</div>';
                }
                
                $statusHtml .= '</div>';
            }
        }
        
        $statusHtml .= '</div>';
        
        return $statusHtml;
    }

    /**
     * Apply additional styling to HTML content for better visual presentation
     */
    private function applyHtmlStyling($content)
    {
        // Apply classes to headers
        $content = preg_replace('/<h1([^>]*)>/', '<h1$1 class="text-lg font-bold text-gray-900 mb-3 mt-4">', $content);
        $content = preg_replace('/<h2([^>]*)>/', '<h2$1 class="text-base font-semibold text-gray-800 mb-2 mt-3">', $content);
        $content = preg_replace('/<h3([^>]*)>/', '<h3$1 class="text-sm font-semibold text-gray-700 mb-2 mt-2">', $content);
        $content = preg_replace('/<h4([^>]*)>/', '<h4$1 class="text-sm font-medium text-gray-700 mb-1 mt-2">', $content);
        $content = preg_replace('/<h5([^>]*)>/', '<h5$1 class="text-sm font-medium text-gray-600 mb-1 mt-1">', $content);
        $content = preg_replace('/<h6([^>]*)>/', '<h6$1 class="text-xs font-medium text-gray-600 mb-1 mt-1">', $content);
        
        // Apply classes to paragraphs
        $content = preg_replace('/<p([^>]*)>/', '<p$1 class="mb-3 text-gray-700">', $content);
        
        // Apply classes to lists
        $content = preg_replace('/<ul([^>]*)>/', '<ul$1 class="list-disc list-inside mb-3 space-y-1">', $content);
        $content = preg_replace('/<ol([^>]*)>/', '<ol$1 class="list-decimal list-inside mb-3 space-y-1">', $content);
        $content = preg_replace('/<li([^>]*)>/', '<li$1 class="text-gray-700">', $content);
        
        // Apply classes to strong and em
        $content = preg_replace('/<strong([^>]*)>/', '<strong$1 class="font-semibold text-gray-900">', $content);
        $content = preg_replace('/<em([^>]*)>/', '<em$1 class="italic text-gray-800">', $content);
        
        // Apply classes to links
        $content = preg_replace('/<a([^>]*href[^>]*)>/', '<a$1 class="text-blue-600 hover:text-blue-800 underline" target="_blank">', $content);
        
        return $content;
    }

    /**
     * Download additional image
     */
    public function downloadImage($imageId)
    {
        try {
            $user = Auth::user();
            $team = Team::where('user_id', $user->id)->firstOrFail();

            $image = \App\Models\ContentImage::where('id', $imageId)
                ->whereHas('content', function($q) use ($team) {
                    $q->where('team_id', $team->id);
                })
                ->firstOrFail();

            $filePath = storage_path('app/' . $image->image_path);
            
            if (!file_exists($filePath)) {
                session()->flash('error', 'File gambar tidak ditemukan.');
                return;
            }

            $fileName = basename($filePath);
            $mimeType = mime_content_type($filePath);

            return response()->download($filePath, $fileName, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
            ]);

        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan saat mengunduh gambar: ' . $e->getMessage());
        }
    }

    public function showContentPreview($contentId)
    {
        $user = Auth::user();
        $team = Team::where('user_id', $user->id)->firstOrFail();

        $content = Content::where('id', $contentId)
            ->where('team_id', $team->id)
            ->with([
                'contentCategory', 
                'schedules', 
                'team.user', 
                'contentMedia.filesMedia', 
                'contentImages'
            ])
            ->firstOrFail();

        // Generate HTML for the modal
        $modalHtml = $this->generateContentPreviewHtml($content);
        
        // Dispatch event with proper Livewire 3 syntax
        $this->dispatch('showContentModal', html: $modalHtml);
    }

    private function generateContentPreviewHtml($content)
    {
        $statusLabel = $this->getStatusLabel($content->status);
        $statusColor = match($content->status) {
            'scheduled' => 'bg-green-100 text-green-800',
            'draft' => 'bg-yellow-100 text-yellow-800',
            'uploaded' => 'bg-blue-100 text-blue-800',
            default => 'bg-gray-100 text-gray-800'
        };

        $platformIcon = $content->platform === 'tiktok' 
            ? '<i class="fab fa-tiktok text-2xl"></i>' 
            : '<i class="fab fa-instagram text-2xl"></i>';
            
        $platformColor = $content->platform === 'tiktok' 
            ? 'bg-black text-white' 
            : 'bg-gradient-to-r from-purple-500 to-pink-500 text-white';

        $thumbnailHtml = '';
        if ($content->thumbnail) {
            $thumbnailHtml = '<img src="' . Storage::url($content->thumbnail) . '" alt="Thumbnail" class="w-full h-48 object-cover rounded-lg">';
        } else {
            $thumbnailHtml = '<div class="w-full h-48 ' . $platformColor . ' rounded-lg flex items-center justify-center">' . $platformIcon . '</div>';
        }

        // Content ideas with HTML rendering (preserving HTML tags)
        $contentIdeasHtml = '';
        if ($content->content_ideas) {
            // Use safe HTML rendering approach - convert markdown and sanitize
            $markdownContent = \Illuminate\Support\Str::markdown($content->content_ideas);
            
            // Allow specific HTML tags and sanitize the content
            $allowedTags = '<h1><h2><h3><h4><h5><h6><p><strong><em><ul><ol><li><br><a><span><div>';
            $sanitizedContentIdeas = strip_tags($markdownContent, $allowedTags);
            
            // Apply additional styling classes to HTML elements
            $styledContent = $this->applyHtmlStyling($sanitizedContentIdeas);
            
            $contentIdeasHtml = '
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-lightbulb mr-2"></i>
                        Ide Konten
                    </h4>
                    <div class="prose prose-sm max-w-none text-gray-700 leading-relaxed content-ideas-preview">' . $styledContent . '</div>
                </div>
            ';
        }

        // Additional images with download and click functionality
        $additionalImagesHtml = '';
        if ($content->contentImages && $content->contentImages->count() > 0) {
            $imagesHtml = '';
            foreach ($content->contentImages as $image) {
                $imageUrl = asset('storage/' . $image->image_path);
                $fileName = basename($image->image_path);
                
                $imagesHtml .= '
                    <div class="relative group">
                        <img src="' . $imageUrl . '" alt="Additional Image" 
                             class="w-full h-24 object-cover rounded-lg border border-gray-200 cursor-pointer hover:opacity-90 transition duration-300"
                             onclick="openImageDetail(\'' . $imageUrl . '\', \'' . addslashes($fileName) . '\', ' . $image->id . ')">
                        
                        <!-- Download Button -->
                        <button type="button" 
                                wire:click="downloadImage(' . $image->id . ')"
                                wire:loading.attr="disabled"
                                wire:loading.class="opacity-50"
                                class="absolute top-1 right-1 w-6 h-6 bg-blue-600 hover:bg-blue-700 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300"
                                title="Download Image">
                            <i class="fas fa-download text-xs"></i>
                        </button>
                        
                        <!-- Click to View Indicator -->
                        <div class="absolute bottom-1 right-1 w-4 h-4 bg-black bg-opacity-60 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <i class="fas fa-expand-alt text-xs"></i>
                        </div>
                    </div>
                ';
            }
            
            $additionalImagesHtml = '
                <div>
                    <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                        <i class="fas fa-images mr-2"></i>
                        Gambar Tambahan (' . $content->contentImages->count() . ')
                        <span class="text-xs text-gray-500 ml-2">(Click untuk detail, Download button)</span>
                    </h4>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                        ' . $imagesHtml . '
                    </div>
                </div>
            ';
        }

        // Schedule information
        $scheduleHtml = '';
        if ($content->schedules->count() > 0) {
            $scheduleInfo = '';
            foreach ($content->schedules as $schedule) {
                $scheduleInfo .= '
                    <div class="flex items-center text-sm text-gray-600 mb-2">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        <span>' . $schedule->schedule_time->format('d F Y, H:i') . '</span>
                    </div>
                    ' . ($schedule->reminder_time ? '
                    <div class="flex items-center text-sm text-gray-600 mb-2">
                        <i class="fas fa-bell mr-2"></i>
                        <span>Reminder: ' . \Carbon\Carbon::parse($schedule->reminder_time)->format('d F Y, H:i') . '</span>
                    </div>
                    ' : '') . '
                ';
            }
            
            $scheduleHtml = '
                <div class="bg-blue-50 rounded-lg p-4">
                    <h4 class="text-sm font-semibold text-blue-700 mb-2 flex items-center">
                        <i class="fas fa-calendar-check mr-2"></i>
                        Informasi Jadwal
                    </h4>
                    ' . $scheduleInfo . '
                </div>
            ';
        }



        // Video/media files
        $mediaHtml = '';
        if ($content->contentMedia && $content->contentMedia->count() > 0) {
            $videoFiles = $content->contentMedia->filter(function($m) { 
                return $m->filesMedia && $m->filesMedia->type === 'video'; 
            });
            
            if ($videoFiles->count() > 0) {
                $mediaHtml = '
                    <div>
                        <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                            <i class="fas fa-video mr-2"></i>
                            File Video
                        </h4>
                        <div class="space-y-3">
                ';
                
                foreach ($videoFiles as $video) {
                    $mediaHtml .= '
                        <video src="' . Storage::url($video->filesMedia->path) . '" controls class="w-full rounded-lg border border-gray-200">
                            Your browser does not support the video tag.
                        </video>
                    ';
                }
                
                $mediaHtml .= '
                        </div>
                    </div>
                ';
            }
        }

        return '
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column: Media & Basic Info -->
                <div class="lg:col-span-1 space-y-4">
                    <!-- Thumbnail -->
                    <div>
                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Thumbnail</h4>
                        ' . $thumbnailHtml . '
                    </div>
                    
                    <!-- Platform & Status -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700">Platform</span>
                            <span class="px-2 py-1 text-xs rounded-full ' . $platformColor . '">
                                <i class="fab fa-' . $content->platform . ' mr-1"></i>
                                ' . ucfirst($content->platform) . '
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">Status</span>
                            <span class="px-2 py-1 text-xs rounded-full ' . $statusColor . '">
                                ' . $statusLabel . '
                            </span>
                        </div>
                    </div>
                    
                    <!-- Creator & Date -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center text-sm text-gray-600 mb-2">
                            <i class="fas fa-user mr-2"></i>
                            <span>Dibuat oleh: ' . ($content->team->user->name ?? 'N/A') . '</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600 mb-2">
                            <i class="fas fa-calendar mr-2"></i>
                            <span>Tanggal: ' . $content->created_at->format('d F Y') . '</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-tag mr-2"></i>
                            <span>Kategori: ' . ($content->contentCategory->name ?? 'No Category') . '</span>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column: Content Details -->
                <div class="lg:col-span-2 space-y-4">
                    <!-- Title & Description -->
                    <div>
                        <h4 class="text-lg font-bold text-gray-900 mb-2">' . e($content->title) . '</h4>
                        ' . ($content->description ? '<p class="text-gray-600 text-sm leading-relaxed">' . e($content->description) . '</p>' : '') . '
                    </div>
                    
                    <!-- Content Ideas -->
                    ' . $contentIdeasHtml . '
                    
                    <!-- Additional Images -->
                    ' . $additionalImagesHtml . '
                    
                    <!-- Schedule Information -->
                    ' . $scheduleHtml . '
                    
                    <!-- Media Files -->
                    ' . $mediaHtml . '
                    
                    <!-- Hashtags -->
                    ' . ($content->hashtags ? '
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h4 class="text-sm font-semibold text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-hashtag mr-2"></i>
                            Hashtags
                        </h4>
                        <div class="flex flex-wrap gap-2">
                            ' . collect(json_decode($content->hashtags, true) ?? [])->map(function($tag) {
                                return '<span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">#' . e($tag) . '</span>';
                            })->implode('') . '
                        </div>
                    </div>
                    ' : '') . '
                </div>
            </div>
        ';
    }

    public function render()
    {
        $user = Auth::user();
        $team = Team::where('user_id', $user->id)->firstOrFail();

        $query = Content::where('team_id', $team->id)
                ->with(['contentCategory', 'schedules', 'team.user', 'contentMedia.filesMedia', 'contentImages']);

        // Apply filters
        if ($this->platform && $this->platform !== 'all') {
            $query->where('platform', $this->platform);
        }

        if ($this->status && $this->status !== 'all') {
            $query->where('status', $this->status);
        }

        if ($this->date) {
            $query->whereHas('schedules', function ($q) {
                $q->whereDate('schedule_time', $this->date);
            });
        }

        $contents = $query->orderBy('created_at', 'desc')->get();

        // Calculate Stats (Always for the team, regardless of filter, or maybe filtered? Usually stats are global or filtered. Let's keep them global for the top cards as per design usually, but user might want filtered stats. The controller did filtered stats? No, controller code from view_file showed separate queries for stats.)
        
        // Re-reading controller logic:
        // Stats were:
        // $totalScheduled = Content::where('team_id', $team->id)->where('status', 'scheduled')->count();
        // $totalDraft = ...
        // These look like global stats for the team.

        $totalScheduled = Content::where('team_id', $team->id)->where('status', 'scheduled')->count();
        $totalDraft = Content::where('team_id', $team->id)->where('status', 'draft')->count();
        $totalUploaded = Content::where('team_id', $team->id)->where('status', 'uploaded')->count();

        // Categories for filter if needed? The view didn't seem to have category filter in the "Filters and Actions" section, only platform, status, date.
        // But categories were passed in previous controller. Let's pass them just in case or if we add category filter later.
        $categories = ContentCategory::where('publish', true)->get();

        return view('livewire.team-scheduler', compact(
            'contents',
            'totalScheduled',
            'totalDraft',
            'totalUploaded',
            'categories'
        ));
    }
}
