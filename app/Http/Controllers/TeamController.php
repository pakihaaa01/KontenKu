<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use App\Models\Team;
use App\Models\Content;
use App\Models\Schedule;
use App\Models\ContentCategory;
use App\Models\AiGeneration;
use App\Models\FilesMedia;
use App\Models\ContentMedia;
use App\Models\ContentImage;
use App\Models\Reminder;
use App\Jobs\SendWhatsAppReminderJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
    /**
     * Menampilkan dashboard team
     */
    public function dashboard()
    {
        $user = Auth::user();
        $team = Team::where('user_id', $user->id)->first();
        
        if (!$team) {
            abort(403, 'Anda tidak terdaftar dalam team manapun.');
        }

        // Stats untuk dashboard team
        $totalTasks = Task::where('team_id', $team->id)->count();
        $todoTasks = Task::where('team_id', $team->id)->where('status', 'To Do')->count();
        $inProgressTasks = Task::where('team_id', $team->id)->where('status', 'In Progress')->count();
        $completedTasks = Task::where('team_id', $team->id)->where('status', 'Done')->count();
        $expiredTasks = Task::where('team_id', $team->id)->where('status', 'Missed')->count();

        // Content stats
        $totalContent = Content::where('team_id', $team->id)->count();
        $draftContent = Content::where('team_id', $team->id)->where('status', 'draft')->count();
        $scheduledContent = Content::where('team_id', $team->id)->where('status', 'scheduled')->count();

        // Recent tasks
        $recentTasks = Task::where('team_id', $team->id)
                         ->with(['leader', 'leader.user'])
                         ->orderBy('created_at', 'desc')
                         ->limit(5)
                         ->get();

        // Recent content
        $recentContent = Content::where('team_id', $team->id)
                             ->with(['contentCategory', 'schedules'])
                             ->orderBy('created_at', 'desc')
                             ->limit(5)
                             ->get();

        return view('users.team.index', compact(
            'totalTasks',
            'todoTasks',
            'inProgressTasks',
            'completedTasks',
            'expiredTasks',
            'totalContent',
            'draftContent',
            'scheduledContent',
            'recentTasks',
            'recentContent',
            'team'
        ));
    }

    /**
     * Menampilkan halaman scheduler team
     */
    public function scheduler()
    {
        return view('team.scheduler');
    }

    /**
     * Menyimpan content baru (hanya team)
     */
    public function createContent()
    {
        $user = Auth::user();
        $team = Team::where('user_id', $user->id)->firstOrFail();
        
        $categories = ContentCategory::where('publish', true)->get();
        
        $tasks = Task::where('team_id', $team->id)
                     ->whereIn('status', ['To Do', 'In Progress'])
                     ->orderBy('due_date', 'asc')
                     ->get();

        return view('team.create-schedule', compact('categories', 'tasks'));
    }

    public function storeContent(Request $request)
    {
        $user = Auth::user();
        $team = Team::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'platform' => 'required|in:tiktok,instagram',
            'content_category_id' => 'required|exists:content_category,id',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'content_ideas' => 'nullable|string|max:1000',
            'hashtags' => 'nullable|string', // Changed to string for comma separated input
            'status' => 'required|in:draft,scheduled,uploaded',
            'estimated_duration_sec' => 'nullable|integer|min:1',
            'schedule_time' => 'required_if:status,scheduled|nullable|date',
            'task_id' => 'nullable|exists:tasks,id',
            // Thumbnail: images only, up to 5MB, minimum dimensions to avoid tiny thumbs
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|dimensions:min_width=200,min_height=200|max:5120', // Max 5MB
            // Content media: allow up to 3 files (images or videos), each up to 50MB
            'content_media' => 'nullable|array|max:3',
            'content_media.*' => 'file|mimes:jpeg,png,jpg,gif,svg,webp,mp4,mov,avi,wmv,flv,webm,mkv|max:51200', // Max 50MB per file
            // Additional images: allow up to 10 files (images only), each up to 2MB
            'additional_images' => 'nullable|array|max:10',
            'additional_images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048', // Max 2MB per file
        ]);

        DB::beginTransaction();
        try {
            // Handle Thumbnail Upload
            $thumbnailPath = null;
            if ($request->hasFile('thumbnail')) {
                $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
            }

            // Process hashtags (comma separated string to array)
            $hashtags = null;
            if (!empty($validated['hashtags'])) {
                $tags = array_map('trim', explode(',', $validated['hashtags']));
                $hashtags = json_encode($tags);
            }

            // Create content
            $content = Content::create([
                'leader_id' => $team->leader_id,
                'team_id' => $team->id,
                'content_category_id' => $validated['content_category_id'],
                'platform' => $validated['platform'],
                'title' => $validated['title'],
                'short_description' => $validated['short_description'] ?? null,
                'description' => $validated['description'],
                'content_ideas' => $validated['content_ideas'] ?? null,
                'hashtags' => $hashtags,
                'status' => $validated['status'],
                'estimated_duration_sec' => $validated['estimated_duration_sec'] ?? null,
                'uuid' => Str::uuid(),
                'task_id' => $validated['task_id'] ?? null,
                'thumbnail' => $thumbnailPath,
            ]);

            // Handle Media Upload
            // Logic: if content_media is present
            if ($request->hasFile('content_media')) {
                $files = $request->file('content_media');
                if (!is_array($files)) {
                    $files = [$files];
                }

                foreach ($files as $file) {
                    $path = $file->store('content_media', 'public');

                    // determine type: image or video or other
                    $mime = $file->getClientMimeType();
                    $type = Str::startsWith($mime, 'image/') ? 'image' : (Str::startsWith($mime, 'video/') ? 'video' : 'other');

                    // compute hash of uploaded tmp file
                    $hash = null;
                    if (is_readable($file->getRealPath())) {
                        $hash = hash_file('sha256', $file->getRealPath());
                    }

                    $filesMedia = FilesMedia::create([
                        'hash' => $hash ?? Str::random(40),
                        'path' => $path,
                        'type' => $type,
                        'mime_type' => $mime,
                        'size' => $file->getSize(),
                        'meta' => json_encode(['original_name' => $file->getClientOriginalName()]),
                    ]);

                    ContentMedia::create([
                        'content_id' => $content->id,
                        'files_media_id' => $filesMedia->id,
                        'role' => 'main', // Default role
                    ]);
                }
            }

            // Handle Additional Images Upload
            if ($request->hasFile('additional_images')) {
                $images = $request->file('additional_images');
                if (!is_array($images)) {
                    $images = [$images];
                }

                foreach ($images as $image) {
                    $path = $image->store('content_images', 'public');
                    
                    ContentImage::create([
                        'content_id' => $content->id,
                        'image_path' => $path,
                        'file_name' => basename($path),
                        'original_name' => $image->getClientOriginalName(),
                        'file_size' => $image->getSize(),
                        'mime_type' => $image->getClientMimeType(),
                    ]);
                }
            }

            // Create schedule if status is scheduled
            if ($validated['status'] === 'scheduled' && !empty($validated['schedule_time'])) {
                $schedule = Schedule::create([
                    'content_id' => $content->id,
                    'schedule_time' => $validated['schedule_time'],
                    'status' => 'pending',
                ]);

                // Auto setup reminder
                $this->autoSetupReminder($content, $schedule, $user);
            }

            DB::commit();

            return redirect()->route('team.scheduler')
                            ->with('success', 'Content berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                            ->with('error', 'Gagal membuat content: ' . $e->getMessage())
                            ->withInput();
        }
    }

    /**
     * Menampilkan halaman edit content
     */
    public function editContent($id)
    {
        $user = Auth::user();
        $team = Team::where('user_id', $user->id)->firstOrFail();
        
        $content = Content::where('team_id', $team->id)
                    ->with([
                        'contentImages',
                        'contentMedia.filesMedia'
                    ])
                    ->findOrFail($id);
        $categories = ContentCategory::where('publish', true)->get();
        
        $tasks = Task::where('team_id', $team->id)
                     ->whereIn('status', ['To Do', 'In Progress'])
                     ->orderBy('due_date', 'asc')
                     ->get();

        return view('team.edit-schedule', compact('content', 'categories', 'tasks'));
    }

    /**
     * Update content (hanya team pemilik content)
     */
    public function updateContent(Request $request, $id)
    {
        // Get authenticated user and team
        $user = Auth::user();
        $team = Team::where('user_id', $user->id)->firstOrFail();
        $content = Content::where('team_id', $team->id)->findOrFail($id);

        // Debug: Log what removed_images contains
        if ($request->has('removed_images')) {
            Log::channel('single')->info('DEBUG: removed_images data', [
                'removed_images' => $request->get('removed_images'),
                'type_of_data' => gettype($request->get('removed_images')),
                'all_keys' => array_keys($request->all()),
            ]);
        }

        // Simple validation approach - removed_images is completely optional
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'platform' => 'required|in:tiktok,instagram',
            'content_category_id' => 'required|exists:content_category,id',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'content_ideas' => 'nullable|string|max:1000',
            'hashtags' => 'nullable|string',
            'status' => 'required|in:draft,scheduled,uploaded',
            'estimated_duration_sec' => 'nullable|integer|min:1',
            'schedule_time' => 'required_if:status,scheduled|nullable|date',
            'task_id' => 'nullable|exists:tasks,id',
            'thumbnail' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg,webp|dimensions:min_width=200,min_height=200|max:5120',
            'content_media' => 'sometimes|array|max:3',
            'content_media.*' => 'sometimes|file|mimes:mp4,mov,avi,wmv,flv,webm,mkv|max:51200',
            'additional_images' => 'sometimes|array|max:10',
            'additional_images.*' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        // Handle removed_images ONLY if user wants to remove images
        if ($request->has('removed_images') && is_array($request->get('removed_images'))) {
            $removedImages = $request->get('removed_images');
            $validIds = [];
            
            // Filter only numeric, non-empty values
            foreach ($removedImages as $imageId) {
                if (!empty($imageId) && is_numeric($imageId) && intval($imageId) > 0) {
                    $validIds[] = intval($imageId);
                }
            }
            
            // Only validate if there are actual IDs to remove
            if (!empty($validIds)) {
                // Validate IDs exist in database and belong to this content
                $existingIds = ContentImage::whereIn('id', $validIds)
                    ->where('content_id', $content->id) // FIX: Use $content->id, not $id
                    ->pluck('id')
                    ->toArray();
                
                // Only include valid IDs that exist and belong to this content
                if (!empty($existingIds)) {
                    $validated['removed_images'] = $existingIds;
                }
            }
        }

        // Enhanced logging for debugging
        Log::channel('single')->info('Content update attempt', [
            'content_id' => $id,
            'user_id' => $user->id,
            'has_thumbnail' => $request->hasFile('thumbnail'),
            'has_content_media' => $request->hasFile('content_media'),
            'has_additional_images' => $request->hasFile('additional_images'),
            'removed_images_count' => count($request->get('removed_images', [])),
            'validation_passed' => true,
            'timestamp' => now()
        ]);

        DB::beginTransaction();
        try {
            // Step 1: Update core content fields first (always works)
            $content->update([
                'content_category_id' => $validated['content_category_id'],
                'platform' => $validated['platform'],
                'title' => $validated['title'],
                'short_description' => $validated['short_description'] ?? null,
                'description' => $validated['description'],
                'content_ideas' => $validated['content_ideas'] ?? null,
                'hashtags' => $validated['hashtags'] ? json_encode(array_map('trim', explode(',', $validated['hashtags']))) : null,
                'status' => $validated['status'],
                'estimated_duration_sec' => $validated['estimated_duration_sec'] ?? null,
                'task_id' => $validated['task_id'] ?? null,
            ]);

            $content->refresh();

            // Step 2: Handle thumbnail upload (non-blocking)
            try {
                if ($request->hasFile('thumbnail')) {
                    if ($content->thumbnail) {
                        Storage::disk('public')->delete($content->thumbnail);
                    }
                    $content->thumbnail = $request->file('thumbnail')->store('thumbnails', 'public');
                    $content->save();
                }
            } catch (\Exception $e) {
                Log::warning('Thumbnail upload failed: ' . $e->getMessage(), ['content_id' => $id]);
            }

            // Step 3: Handle content media uploads (non-blocking)
            try {
                if ($request->hasFile('content_media')) {
                    $files = $request->file('content_media');
                    if (!is_array($files)) {
                        $files = [$files];
                    }

                    foreach ($files as $file) {
                        $path = $file->store('content_media', 'public');
                        $mime = $file->getClientMimeType();
                        $type = Str::startsWith($mime, 'image/') ? 'image' : (Str::startsWith($mime, 'video/') ? 'video' : 'other');

                        $filesMedia = FilesMedia::create([
                            'hash' => is_readable($file->getRealPath()) ? hash_file('sha256', $file->getRealPath()) : Str::random(40),
                            'path' => $path,
                            'type' => $type,
                            'mime_type' => $mime,
                            'size' => $file->getSize(),
                            'meta' => json_encode(['original_name' => $file->getClientOriginalName()]),
                        ]);

                        ContentMedia::create([
                            'content_id' => $content->id,
                            'files_media_id' => $filesMedia->id,
                            'role' => 'main',
                        ]);
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Content media upload failed: ' . $e->getMessage(), ['content_id' => $id]);
            }

            // Step 4: Handle additional images removal (non-blocking)
            try {
                if (!empty($validated['removed_images'])) {
                    // Filter out empty/null values and ensure we have valid IDs
                    $imageIdsToRemove = array_filter($validated['removed_images'], function($id) {
                        return !empty($id) && is_numeric($id);
                    });

                    if (!empty($imageIdsToRemove)) {
                        $imagesToRemove = ContentImage::whereIn('id', $imageIdsToRemove)
                            ->where('content_id', $content->id)
                            ->get();

                        foreach ($imagesToRemove as $image) {
                            if (Storage::disk('public')->exists($image->image_path)) {
                                Storage::disk('public')->delete($image->image_path);
                            }
                            $image->delete();
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Additional images removal failed: ' . $e->getMessage(), ['content_id' => $id]);
            }

            // Step 5: Handle additional images upload (non-blocking)
            try {
                if ($request->hasFile('additional_images')) {
                    $images = $request->file('additional_images');
                    if (!is_array($images)) {
                        $images = [$images];
                    }

                    foreach ($images as $image) {
                        $path = $image->store('content_images', 'public');
                        
                        ContentImage::create([
                            'content_id' => $content->id,
                            'image_path' => $path,
                            'file_name' => basename($path),
                            'original_name' => $image->getClientOriginalName(),
                            'file_size' => $image->getSize(),
                            'mime_type' => $image->getClientMimeType(),
                        ]);
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Additional images upload failed: ' . $e->getMessage(), ['content_id' => $id]);
            }

            // Step 6: Handle schedule updates (non-blocking)
            try {
                if ($validated['status'] === 'scheduled' && !empty($validated['schedule_time'])) {
                    $schedule = Schedule::where('content_id', $content->id)->first();
                    
                    $scheduleData = [
                        'schedule_time' => $validated['schedule_time'],
                        'status' => 'pending',
                    ];

                    if ($schedule) {
                        $schedule->update($scheduleData);
                        // Update existing reminders if schedule changed
                        $this->updateExistingReminders($schedule, $user);
                    } else {
                        $scheduleData['content_id'] = $content->id;
                        $schedule = Schedule::create($scheduleData);
                        // Auto setup reminder for new schedule
                        $this->autoSetupReminder($content, $schedule, $user);
                    }
                } elseif ($validated['status'] !== 'scheduled') {
                    Schedule::where('content_id', $content->id)->delete();
                    // Also delete associated reminders
                    Reminder::whereHas('schedule', function($query) use ($content) {
                        $query->where('content_id', $content->id);
                    })->delete();
                }
            } catch (\Exception $e) {
                Log::warning('Schedule update failed: ' . $e->getMessage(), ['content_id' => $id]);
            }

            DB::commit();

            Log::channel('single')->info('Content update successful', [
                'content_id' => $id,
                'user_id' => $user->id,
                'updated_fields' => array_keys($content->getChanges()),
                'timestamp' => now()
            ]);

            return redirect()->route('team.scheduler')
                            ->with('success', 'Content berhasil diupdate!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::channel('single')->error('Content update failed', [
                'content_id' => $id,
                'user_id' => $user->id,
                'error_message' => $e->getMessage(),
                'error_trace' => $e->getTraceAsString(),
                'request_data' => $request->except(['_token', 'thumbnail', 'content_media', 'additional_images']),
                'timestamp' => now()
            ]);

            return redirect()->back()
                            ->with('error', 'Gagal mengupdate content: ' . $e->getMessage())
                            ->withInput()
                            ->withErrors(['general' => 'Terjadi kesalahan saat memproses request. Silakan coba lagi.']);
        }
    }

    /**
     * Hapus content (hanya team pemilik content)
     */
    public function deleteContent($id)
    {
        $user = Auth::user();
        $team = Team::where('user_id', $user->id)->firstOrFail();
        
        $content = Content::where('team_id', $team->id)->findOrFail($id);
        $content->delete();

        return redirect()->route('team.scheduler')
                        ->with('success', 'Content berhasil dihapus!');
    }

    /**
     * Menampilkan halaman tasks team
     */
    public function tasks(Request $request)
    {
        $user = Auth::user();
        $team = Team::where('user_id', $user->id)->firstOrFail();
        
        $status = $request->get('status');
        
        $query = Task::where('team_id', $team->id);
        
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        
        $tasks = $query->orderBy('due_date', 'asc')->get();
        
        // Stats
        $todoTasks = Task::where('team_id', $team->id)->where('status', 'To Do')->count();
        $inProgressTasks = Task::where('team_id', $team->id)->where('status', 'In Progress')->count();
        $completedTasks = Task::where('team_id', $team->id)->where('status', 'Done')->count();
        
        return view('team.tasks', compact('tasks', 'status', 'todoTasks', 'inProgressTasks', 'completedTasks'));
    }

    /**
     * Menampilkan halaman AI generator
     */
    public function generator()
    {
        return view('team.generator');
    }

    /**
     * Menampilkan halaman profile team
     */
    public function profile()
    {
        $user = Auth::user();
        $team = Team::where('user_id', $user->id)->firstOrFail();
        return view('team.profile', compact('user', 'team'));
    }

    /**
     * Update profile team
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $team = Team::where('user_id', $user->id)->firstOrFail();

        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'jobdesk' => 'nullable|string|max:1000',
            'whatsapp_number' => 'nullable|regex:/^\+[0-9]{10,15}$/',
        ]);

        DB::beginTransaction();
        try {
            // Update user data
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'whatsapp_number' => $validated['whatsapp_number'] ?: null,
            ]);

            // Update team data
            $team->update([
                'jobdesk' => $validated['jobdesk'],
            ]);

            DB::commit();

            return redirect()->route('team.profile')
                            ->with('success', 'Profile berhasil diupdate!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                            ->with('error', 'Gagal mengupdate profile: ' . $e->getMessage())
                            ->withInput();
        }
    }

    /**
     * Get content detail untuk modal (oleh Leader)
     */
    public function getContentDetail($id)
    {
        $user = Auth::user();
        $team = Team::where('user_id', $user->id)->firstOrFail();
        
        $content = Content::where('team_id', $team->id)
                    ->with([
                        'contentCategory',
                        'contentImages', 
                        'schedules',
                        'contentMedia.filesMedia'
                    ])
                    ->findOrFail($id);

        return response()->json([
            'id' => $content->id,
            'title' => $content->title,
            'platform' => $content->platform,
            'status' => $content->status,
            'category_name' => $content->contentCategory->name ?? 'No Category',
            'short_description' => $content->short_description,
            'description' => $content->description,
            'content_ideas' => $content->content_ideas,
            'hashtags' => $content->hashtags ? json_decode($content->hashtags, true) : [],
            'estimated_duration_sec' => $content->estimated_duration_sec,
            'thumbnail' => $content->thumbnail ? Storage::url($content->thumbnail) : null,
            'schedule_time' => $content->schedules->first() ? $content->schedules->first()->schedule_time->format('Y-m-d H:i:s') : null,
            'content_images' => $content->contentImages->map(function($img) {
                return [
                    'id' => $img->id,
                    'path' => Storage::url($img->image_path),
                    'file_name' => $img->file_name,
                    'original_name' => $img->original_name
                ];
            }),
            'content_media' => $content->contentMedia->map(function($cm) {
                return [
                    'type' => $cm->filesMedia->type,
                    'path' => Storage::url($cm->filesMedia->path),
                    'mime_type' => $cm->filesMedia->mime_type,
                    'size' => $cm->filesMedia->size
                ];
            }),
            'created_at' => $content->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $content->updated_at->format('Y-m-d H:i:s')
        ]);
    }

    /**
     * Export schedule untuk team
     */
    public function exportSchedule(Request $request)
    {
        $user = Auth::user();
        $team = Team::where('user_id', $user->id)->firstOrFail();

        // Filters
        $platform = $request->get('platform');
        $status = $request->get('status');

        $query = Content::where('team_id', $team->id)
                    ->with(['contentCategory', 'schedules']);

        if ($platform && $platform !== 'all') {
            $query->where('platform', $platform);
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $contents = $query->orderBy('created_at', 'desc')->get();

        // Generate CSV
        $fileName = 'schedule_export_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function() use ($contents) {
            $file = fopen('php://output', 'w');
            
            // Header CSV
            fputcsv($file, [
                'Title',
                'Platform',
                'Category',
                'Status',
                'Schedule Time',
                'Short Description',
                'Created At'
            ]);

            // Data CSV
            foreach ($contents as $content) {
                $scheduleTime = $content->schedules->first() ? 
                    $content->schedules->first()->schedule_time->format('Y-m-d H:i:s') : 
                    'Not Scheduled';
                
                fputcsv($file, [
                    $content->title,
                    $content->platform,
                    $content->contentCategory->name ?? 'No Category',
                    $content->status,
                    $scheduleTime,
                    $content->short_description ?? '',
                    $content->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Setup WhatsApp reminder untuk content
     */
    public function setupReminder(Request $request)
    {
        try {
            $request->validate([
                'content_id' => 'required|exists:content,id',
                'phone_number' => 'nullable|string',
            ]);

            $user = Auth::user();
            $team = Team::where('user_id', $user->id)->firstOrFail();
            
            $content = Content::where('team_id', $team->id)
                        ->with('schedules')
                        ->findOrFail($request->content_id);

            $schedule = $content->schedules->first();
            if (!$schedule) {
                return response()->json([
                    'success' => false,
                    'message' => 'Schedule tidak ditemukan untuk content ini'
                ]);
            }

            // Create reminder - use profile WhatsApp number or provided number
            $phoneNumber = $request->phone_number ?: $user->whatsapp_number;
            
            // Validate WhatsApp number is available
            if (!$phoneNumber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nomor WhatsApp belum diatur di profile. Silakan update profile terlebih dahulu.'
                ]);
            }

            $reminder = Reminder::create([
                'schedule_id' => $schedule->id,
                'user_id' => $user->id,
                'phone_number' => $phoneNumber,
                'message' => $this->generateReminderMessage($content, $schedule, $user),
                'delivery_method' => 'whatsapp',
                'status' => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Reminder berhasil disetup',
                'reminder_id' => $reminder->id
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal setup reminder: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Trigger reminder manual
     */
    public function triggerReminder($reminderId)
    {
        try {
            $user = Auth::user();
            $team = Team::where('user_id', $user->id)->firstOrFail();
            
            $reminder = Reminder::whereHas('schedule.content', function($query) use ($team) {
                        $query->where('team_id', $team->id);
                    })
                    ->findOrFail($reminderId);

            // Queue the reminder job
            dispatch(new SendWhatsAppReminderJob($reminder->id));

            return response()->json([
                'success' => true,
                'message' => 'Reminder berhasil di-trigger untuk background processing'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal trigger reminder: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Lihat status reminder
     */
    public function getReminderStatus($contentId)
    {
        try {
            $user = Auth::user();
            $team = Team::where('user_id', $user->id)->firstOrFail();
            
            $content = Content::where('team_id', $team->id)
                        ->with(['schedules.reminders.user'])
                        ->findOrFail($contentId);

            $reminders = $content->schedules->flatMap(function($schedule) {
                return $schedule->reminders;
            })->map(function($reminder) {
                return [
                    'id' => $reminder->id,
                    'reminder_minutes' => $reminder->reminder_minutes,
                    'status' => $reminder->status,
                    'phone_number' => $reminder->phone_number,
                    'delivery_method' => $reminder->delivery_method,
                    'sent_at' => $reminder->sent_at ? $reminder->sent_at->format('Y-m-d H:i:s') : null,
                    'error_message' => $reminder->error_message,
                    'retry_count' => $reminder->retry_count,
                    'user_name' => $reminder->user->name ?? 'Unknown'
                ];
            });

            return response()->json([
                'success' => true,
                'reminders' => $reminders
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil status reminder: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Auto setup reminder ketika content dijadwalkan
     */
    private function autoSetupReminder($content, $schedule, $user)
    {
        try {
            // Hanya setup reminder jika user memiliki nomor WhatsApp
            if (!$user->whatsapp_number) {
                return null;
            }

            // Get reminder minutes from config (default 30 minutes)
            $reminderMinutes = config('whatsapp.reminder.minutes_before', 30);

            // Don't setup reminder if schedule time is in the past
            if ($schedule->schedule_time->isPast()) {
                return null;
            }

            $reminder = Reminder::create([
                'schedule_id' => $schedule->id,
                'user_id' => $user->id,
                'phone_number' => $user->whatsapp_number,
                'message' => $this->generateReminderMessage($content, $schedule, $user),
                'delivery_method' => 'whatsapp',
                'status' => 'pending',
                'reminder_minutes' => $reminderMinutes,
            ]);

            Log::info('Auto reminder setup berhasil', [
                'content_id' => $content->id,
                'reminder_id' => $reminder->id,
                'reminder_minutes' => $reminderMinutes
            ]);

            return $reminder;

        } catch (\Exception $e) {
            Log::error('Auto setup reminder gagal', [
                'content_id' => $content->id,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Update existing reminders when schedule changes
     */
    private function updateExistingReminders($schedule, $user)
    {
        try {
            $reminders = Reminder::where('schedule_id', $schedule->id)
                               ->where('status', 'pending')
                               ->get();

            foreach ($reminders as $reminder) {
                // Just regenerate the message to reflect any schedule changes
                $reminder->update([
                    'message' => $this->generateReminderMessage($schedule->content, $schedule, $reminder->user)
                ]);
            }

            Log::info('Existing reminders updated', [
                'schedule_id' => $schedule->id,
                'updated_count' => $reminders->count()
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to update existing reminders', [
                'schedule_id' => $schedule->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Generate reminder message
     */
    private function generateReminderMessage($content, $schedule, $user)
    {
        $template = config('whatsapp.reminder.default_message_template');
        
        $replacements = [
            '{content_title}' => $content->title ?? 'Konten',
            '{schedule_time}' => $schedule->schedule_time ? 
                $schedule->schedule_time->format('d/m/Y H:i') : 'Unknown',
            '{team_name}' => $content->team->name ?? 'Team',
            '{platform}' => $content->platform ?? 'Unknown',
            '{user_name}' => $user->name ?? 'Team Member'
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }
}
