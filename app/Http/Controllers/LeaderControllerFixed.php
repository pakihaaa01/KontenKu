<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use App\Models\FilesMedia;
use App\Models\ContentMedia;
use App\Models\Team;
use App\Models\Content;
use App\Models\Schedule;
use App\Models\LeadersProfile;
use App\Models\KategoriKonten;
use App\Models\NicheAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class LeaderControllerFixed extends Controller
{
    /**
     * Update content (leader can update any content under their leadership) - ENHANCED VERSION
     */
    public function updateScheduler(Request $request, $id)
    {
        // Step 1: Debug logging
        error_log('=== UPDATE SCHEDULER DEBUG START ===');
        error_log('Request Method: ' . $request->method());
        error_log('Request URL: ' . $request->url());
        error_log('Content ID: ' . $id);
        error_log('User ID: ' . (Auth::check() ? Auth::id() : 'NOT AUTHENTICATED'));
        
        // Step 2: Authentication check
        if (!Auth::check()) {
            error_log('Authentication failed');
            return redirect()->back()->with('error', 'Anda harus login untuk mengakses halaman ini.');
        }
        
        $user = Auth::user();
        error_log('User authenticated: ' . $user->email);

        // Step 3: Leader profile check
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->first();
        if (!$leaderProfile) {
            error_log('Leader profile not found for user: ' . $user->id);
            return redirect()->back()->with('error', 'Profil leader tidak ditemukan.');
        }
        error_log('Leader profile found: ' . $leaderProfile->id);

        // Step 4: Content authorization check
        $content = Content::where('leader_id', $leaderProfile->id)->find($id);
        if (!$content) {
            error_log('Content not found or not authorized. ID: ' . $id . ', Leader ID: ' . $leaderProfile->id);
            return redirect()->back()->with('error', 'Konten tidak ditemukan atau Anda tidak memiliki akses untuk mengedit konten ini.');
        }
        error_log('Content found and authorized: ' . $content->id . ' - ' . $content->title);

        // Step 5: Check for file upload errors
        if (!empty($_FILES)) {
            error_log('File upload detected');
            foreach ($_FILES as $field => $fileData) {
                if (is_array($fileData['error'])) {
                    foreach ($fileData['error'] as $error) {
                        if ($error !== UPLOAD_ERR_OK) {
                            error_log('File upload error in ' . $field . ': ' . $error);
                            $errorMessage = $this->getUploadErrorMessage($error);
                            return redirect()->back()->with('error', 'Upload error: ' . $errorMessage)->withInput();
                        }
                    }
                } else {
                    if ($fileData['error'] !== UPLOAD_ERR_OK) {
                        error_log('File upload error in ' . $field . ': ' . $fileData['error']);
                        $errorMessage = $this->getUploadErrorMessage($fileData['error']);
                        return redirect()->back()->with('error', 'Upload error: ' . $errorMessage)->withInput();
                    }
                }
            }
        }

        // Step 6: Validation
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:200',
                'platform' => 'required|in:tiktok,instagram',
                'content_category_id' => 'required|exists:content_category,id',
                'short_description' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'hashtags' => 'nullable|string',
                'status' => 'required|in:draft,scheduled,uploaded',
                'estimated_duration_sec' => 'nullable|integer|min:1',
                'schedule_time' => 'required_if:status,scheduled|nullable|date',
                'task_id' => 'nullable|exists:tasks,id',
                'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|dimensions:min_width=200,min_height=200|max:5120',
                'content_media' => 'nullable|array|max:3',
                'content_media.*' => 'file|mimes:jpeg,png,jpg,gif,svg,webp,mp4,mov,avi,wmv,flv,webm,mkv|max:51200',
            ]);
            error_log('Validation passed successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            error_log('Validation failed: ' . $e->getMessage());
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Data yang dikirim tidak valid. Silakan periksa kembali input Anda.');
        }

        DB::beginTransaction();
        try {
            error_log('Starting database transaction');

            // Step 7: Handle thumbnail upload
            if ($request->hasFile('thumbnail')) {
                error_log('Processing thumbnail upload');
                if ($content->thumbnail) {
                    Storage::disk('public')->delete($content->thumbnail);
                    error_log('Old thumbnail deleted: ' . $content->thumbnail);
                }
                $content->thumbnail = $request->file('thumbnail')->store('thumbnails', 'public');
                error_log('New thumbnail uploaded: ' . $content->thumbnail);
            }

            // Step 8: Process hashtags
            $hashtags = null;
            if (!empty($validated['hashtags'])) {
                $tags = array_map('trim', explode(',', $validated['hashtags']));
                $hashtags = json_encode($tags);
                error_log('Hashtags processed: ' . $hashtags);
            }

            // Step 9: Update main content fields
            $content->update([
                'content_category_id' => $validated['content_category_id'],
                'platform' => $validated['platform'],
                'title' => $validated['title'],
                'short_description' => $validated['short_description'] ?? null,
                'description' => $validated['description'],
                'hashtags' => $hashtags,
                'status' => $validated['status'],
                'estimated_duration_sec' => $validated['estimated_duration_sec'] ?? null,
                'task_id' => $validated['task_id'] ?? null,
            ]);
            error_log('Content fields updated');

            // Step 10: Handle content media
            if ($request->hasFile('content_media')) {
                error_log('Processing content media upload');
                $files = $request->file('content_media');
                if (!is_array($files)) {
                    $files = [$files];
                }

                foreach ($files as $file) {
                    $path = $file->store('content_media', 'public');
                    error_log('Media file uploaded: ' . $path);

                    $mime = $file->getClientMimeType();
                    $type = Str::startsWith($mime, 'image/') ? 'image' : (Str::startsWith($mime, 'video/') ? 'video' : 'other');
                    error_log('Media type detected: ' . $type);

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
                    error_log('FilesMedia record created: ' . $filesMedia->id);

                    ContentMedia::create([
                        'content_id' => $content->id,
                        'files_media_id' => $filesMedia->id,
                        'role' => 'main',
                    ]);
                    error_log('ContentMedia record created');
                }
            }

            // Step 11: Handle schedule
            if ($validated['status'] === 'scheduled' && !empty($validated['schedule_time'])) {
                error_log('Processing schedule update');
                $schedule = Schedule::where('content_id', $content->id)->first();

                $scheduleData = [
                    'schedule_time' => $validated['schedule_time'],
                    'status' => 'pending',
                ];

                if ($schedule) {
                    $schedule->update($scheduleData);
                    error_log('Schedule updated: ' . $schedule->id);
                } else {
                    $scheduleData['content_id'] = $content->id;
                    $newSchedule = Schedule::create($scheduleData);
                    error_log('New schedule created: ' . $newSchedule->id);
                }
            } elseif ($validated['status'] !== 'scheduled') {
                Schedule::where('content_id', $content->id)->delete();
                error_log('Schedule deleted (status not scheduled)');
            }

            DB::commit();
            error_log('Database transaction committed successfully');
            
            // Step 12: Refresh content to verify updates
            $content->refresh();
            error_log('Final content state:');
            error_log('  ID: ' . $content->id);
            error_log('  Title: ' . $content->title);
            error_log('  Platform: ' . $content->platform);
            error_log('  Status: ' . $content->status);
            error_log('  Updated At: ' . $content->updated_at);

            return redirect()->route('leader.scheduler')
                            ->with('success', 'Content berhasil diupdate!');

        } catch (\Exception $e) {
            DB::rollBack();
            error_log('Transaction failed: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->back()
                            ->with('error', 'Gagal mengupdate content: ' . $e->getMessage())
                            ->withInput();
        }
    }

    /**
     * Helper method to get human-readable upload error messages
     */
    private function getUploadErrorMessage($errorCode)
    {
        switch ($errorCode) {
            case UPLOAD_ERR_INI_SIZE:
                return 'File exceeds upload_max_filesize directive in php.ini';
            case UPLOAD_ERR_FORM_SIZE:
                return 'File exceeds MAX_FILE_SIZE directive in HTML form';
            case UPLOAD_ERR_PARTIAL:
                return 'File was only partially uploaded';
            case UPLOAD_ERR_NO_FILE:
                return 'No file was uploaded';
            case UPLOAD_ERR_NO_TMP_DIR:
                return 'Missing temporary folder';
            case UPLOAD_ERR_CANT_WRITE:
                return 'Failed to write file to disk';
            case UPLOAD_ERR_EXTENSION:
                return 'File upload stopped by extension';
            default:
                return 'Unknown upload error';
        }
    }
}

