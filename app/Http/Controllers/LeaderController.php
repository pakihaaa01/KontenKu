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

class LeaderController extends Controller
{
    /**
     * Menampilkan dashboard leader
     */
    public function dashboard()
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->first();

        if (!$leaderProfile) {
            return redirect()->route('leader.profile')
                ->with('error', 'Silakan lengkapi profil leader terlebih dahulu.');
        }

        // Stats untuk dashboard
        $totalTeamMembers = Team::where('leader_id', $leaderProfile->id)->count();
        $totalTasks = Task::where('leader_id', $leaderProfile->id)->count();
        $completedTasks = Task::where('leader_id', $leaderProfile->id)
            ->where('status', 'Done')
            ->count();
        $pendingTasks = Task::where('leader_id', $leaderProfile->id)
            ->whereIn('status', ['To Do', 'In Progress'])
            ->count();

        // Konten stats
        $totalKonten = Content::where('leader_id', $leaderProfile->id)->count();
        $scheduledKonten = Content::where('leader_id', $leaderProfile->id)
            ->where('status', 'scheduled')
            ->count();
        $uploadedKonten = Content::where('leader_id', $leaderProfile->id)
            ->where('status', 'uploaded')
            ->count();

        // Recent activities
        $recentTasks = Task::where('leader_id', $leaderProfile->id)
            ->with(['team', 'team.user'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentKonten = Content::where('leader_id', $leaderProfile->id)
            ->with(['contentCategory', 'team'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('users.leader.index', compact(
            'totalTeamMembers',
            'totalTasks',
            'completedTasks',
            'pendingTasks',
            'totalKonten',
            'scheduledKonten',
            'uploadedKonten',
            'recentTasks',
            'recentKonten',
            'leaderProfile'
        ));
    }

    /**
     * Menampilkan halaman scheduler
     */
    public function scheduler(Request $request)
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->first();

        // Filters
        $platform = $request->get('platform');
        $status = $request->get('status');
        $date = $request->get('date');

        if (!$leaderProfile) {
            return redirect()->route('leader.profile')
                ->with('error', 'Silakan lengkapi profil leader terlebih dahulu.');
        }

        $query = Content::where('leader_id', $leaderProfile->id)
            ->with(['team.user', 'contentCategory', 'schedules']);

        // Apply filters
        if ($platform && $platform !== 'all') {
            $query->where('platform', $platform);
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($date) {
            $query->whereHas('schedules', function ($q) use ($date) {
                $q->whereDate('schedule_time', $date);
            });
        }

        $content = $query->orderBy('created_at', 'desc')->get();

        // Group by schedule date and collect unscheduled (drafts)
        $schedules = [];
        $unscheduled = [];
        foreach ($content as $item) {
            if ($item->schedules->count() > 0) {
                foreach ($item->schedules as $schedule) {
                    $dateKey = $schedule->schedule_time->format('d M Y');
                    if (!isset($schedules[$dateKey])) {
                        $schedules[$dateKey] = [];
                    }
                    $schedules[$dateKey][] = [
                        'content' => $item,
                        'schedule' => $schedule
                    ];
                }
            } else {
                $dateKey = $item->created_at->format('d M Y');
                if (!isset($unscheduled[$dateKey])) {
                    $unscheduled[$dateKey] = [];
                }
                $unscheduled[$dateKey][] = ['content' => $item, 'schedule' => null];
            }
        }

        // Stats
        $totalScheduled = Content::where('leader_id', $leaderProfile->id)
            ->where('status', 'scheduled')
            ->count();
        $totalDraft = Content::where('leader_id', $leaderProfile->id)
            ->where('status', 'draft')
            ->count();
        $totalUploaded = Content::where('leader_id', $leaderProfile->id)
            ->where('status', 'uploaded')
            ->count();

        // Platform distribution
        $platformStats = Content::where('leader_id', $leaderProfile->id)
            ->selectRaw('platform, COUNT(*) as count')
            ->groupBy('platform')
            ->get();

        $teams = Team::where('leader_id', $leaderProfile->id)->get();
        $categories = \App\Models\ContentCategory::where('publish', true)->get();

        return view('users.leader.scheduler', compact(
            'schedules',
            'unscheduled',
            'totalScheduled',
            'totalDraft',
            'totalUploaded',
            'platformStats',
            'teams',
            'categories',
            'platform',
            'status',
            'date'
        ));
    }

    /**
     * Menampilkan halaman teams & tasks
     */
    public function teams()
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->firstOrFail();

        $teams = Team::where('leader_id', $leaderProfile->id)
            ->with(['user', 'tasks'])
            ->get();

        $tasks = Task::where('leader_id', $leaderProfile->id)
            ->with(['team', 'team.user', 'content'])
            ->orderBy('created_at', 'desc')
            ->get();

        $contents = Content::where('leader_id', $leaderProfile->id)->get();

        // Stats
        $totalTeamMembers = $teams->count();
        $todoTasks = $tasks->where('status', 'To Do')->count();
        $inProgressTasks = $tasks->where('status', 'In Progress')->count();
        $completedTasks = $tasks->where('status', 'Done')->count();
        $expiredTasks = $tasks->where('status', 'Missed')->count();

        return view('users.leader.teams', compact(
            'teams',
            'tasks',
            'contents',
            'totalTeamMembers',
            'todoTasks',
            'inProgressTasks',
            'completedTasks',
            'expiredTasks'
        ));
    }

    /**
     * Menyimpan team member baru
     */
    public function showAddTeam()
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->firstOrFail();

        // Check team slot availability
        $currentTeamCount = Team::where('leader_id', $leaderProfile->id)->count();

        if ($currentTeamCount >= 5) {
            return redirect()->route('leader.teams')
                ->with('error', 'Anda sudah mencapai batas maksimal team member (5 orang).');
        }

        // Count available users
        $availableUsersCount = User::where('role', 'team')
            ->whereDoesntHave('teams', function ($query) use ($leaderProfile) {
                $query->where('leader_id', $leaderProfile->id);
            })
            ->where('is_active', true)
            ->count();

        return view('users.leader.add-team', compact(
            'currentTeamCount',
            'availableUsersCount'
        ));
    }

    // Update storeTeam method
    public function storeTeam(Request $request)
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:teams,user_id',
            'jobdesk' => 'required|string',
            'readable_password' => 'required|string|min:6',
        ]);

        // Check team slot availability
        $currentTeamCount = Team::where('leader_id', $leaderProfile->id)->count();
        if ($currentTeamCount >= 5) {
            return redirect()->route('leader.add-team')
                ->with('error', 'Anda sudah mencapai batas maksimal team member (5 orang).');
        }

        // Check if user has team role
        $teamUser = User::where('id', $validated['user_id'])
            ->where('role', 'team')
            ->first();

        if (!$teamUser) {
            return redirect()->back()
                ->with('error', 'User yang dipilih tidak memiliki role "team".');
        }

        // Check if user is active
        if (!$teamUser->is_active) {
            return redirect()->back()
                ->with('error', 'User yang dipilih tidak aktif.');
        }

        $team = Team::create([
            'leader_id' => $leaderProfile->id,
            'user_id' => $validated['user_id'],
            'jobdesk' => $validated['jobdesk'],
            'readable_password' => $validated['readable_password'],
        ]);

        // TODO: Send invitation email to team member

        return redirect()->route('users.leader.teams')
            ->with('success', 'Team member berhasil ditambahkan! Email invitation telah dikirim.');
    }

    /**
     * Update team member
     */
    public function updateTeam(Request $request, $id)
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->firstOrFail();

        $team = Team::where('leader_id', $leaderProfile->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'jobdesk' => 'required|string',
            'readable_password' => 'required|string|min:6',
        ]);

        $team->update($validated);

        return redirect()->route('users.leader.teams')
            ->with('success', 'Team member berhasil diupdate!');
    }

    /**
     * Hapus team member
     */
    public function deleteTeam($id)
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->firstOrFail();

        $team = Team::where('leader_id', $leaderProfile->id)
            ->findOrFail($id);

        $team->delete();

        return redirect()->route('leader.teams')
            ->with('success', 'Team member berhasil dihapus!');
    }

    /**
     * Menyimpan task baru
     */
    public function showAssignTaskForm()
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->firstOrFail();

        $teams = Team::where('leader_id', $leaderProfile->id)->get();
        $contents = Content::where('leader_id', $leaderProfile->id)->get();

        return view('users.leader.assign-task', compact('teams', 'contents'));
    }

    public function storeTask(Request $request)
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'description' => 'required|string',
            'team_id' => 'required|exists:teams,id',
            'content_id' => 'nullable|exists:content,id',
            'due_date' => 'required|date',
            'status' => 'required|in:To Do,In Progress,Done,Missed',
        ]);

        // If due_date already past and task not done, mark as Missed
        $statusToStore = $validated['status'];
        if (now()->toDateString() > $validated['due_date'] && $statusToStore !== 'Done') {
            $statusToStore = 'Missed';
        }

        $task = Task::create([
            'leader_id' => $leaderProfile->id,
            'team_id' => $validated['team_id'],
            'content_id' => $validated['content_id'] ?? null,
            'description' => $validated['description'],
            'due_date' => $validated['due_date'],
            'status' => $statusToStore,
        ]);

        return redirect()->route('leader.teams')
            ->with('success', 'Task berhasil dibuat!');
    }

    /**
     * Update task
     */
    public function updateTask(Request $request, $id)
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->firstOrFail();

        $task = Task::where('leader_id', $leaderProfile->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'description' => 'required|string',
            'team_id' => 'required|exists:teams,id',
            'content_id' => 'nullable|exists:content,id',
            'due_date' => 'required|date',
            'status' => 'required|in:To Do,In Progress,Done,Missed',
        ]);

        // Update completed_at if status changed to Done
        if ($validated['status'] === 'Done' && $task->status !== 'Done') {
            $validated['completed_at'] = now();
        } elseif ($validated['status'] !== 'Done') {
            $validated['completed_at'] = null;
        }

        // If due_date is past and status not Done, force Missed
        if (now()->toDateString() > $validated['due_date'] && $validated['status'] !== 'Done') {
            $validated['status'] = 'Missed';
        }

        $task->update($validated);

        return redirect()->route('leader.teams')
            ->with('success', 'Task berhasil diupdate!');
    }

    /**
     * Hapus task
     */
    public function deleteTask($id)
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->firstOrFail();

        $task = Task::where('leader_id', $leaderProfile->id)
            ->findOrFail($id);

        $task->delete();

        return redirect()->route('leader.teams')
            ->with('success', 'Task berhasil dihapus!');
    }

    /**
     * Menampilkan halaman profile
     */
    public function profile()
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->first();

        $niches = NicheAccount::where('publish', true)->get();

        return view('users.leader.profile', compact(
            'user',
            'leaderProfile',
            'niches'
        ));
    }

    /**
     * Update profile information
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users')->ignore($user->id)
            ],
            'tiktok_username' => 'nullable|string|max:100',
            'instagram_username' => 'nullable|string|max:100',
            'niche_id' => 'nullable|exists:niche_akun,id',
            'photo_profile' => 'nullable|image|max:2048',
        ]);

        // Update user
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Handle profile photo upload
        if ($request->hasFile('photo_profile')) {
            // Delete old photo
            if ($user->photo_profile) {
                Storage::disk('public')->delete($user->photo_profile);
            }
            $photoPath = $request->file('photo_profile')->store('profile-photos', 'public');
            $user->update(['photo_profile' => $photoPath]);
        }

        // Update or create leader profile
        $leaderProfile = LeadersProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'niche_id' => $validated['niche_id'],
                'tiktok_username' => $validated['tiktok_username'],
                'instagram_username' => $validated['instagram_username'],
            ]
        );

        return redirect()->route('leader.profile')
            ->with('success', 'Profile berhasil diupdate!');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('leader.profile')
            ->with('success', 'Password berhasil diubah!');
    }

    /**
     * Connect Google account
     */
    public function connectGoogle()
    {
        // This would typically redirect to Google OAuth
        // For demo, we'll just set a dummy google_id
        $user = Auth::user();

        $user->update([
            'google_id' => 'demo_google_id_' . Str::random(10),
        ]);

        return redirect()->route('leader.profile')
            ->with('success', 'Akun Google berhasil dihubungkan!');
    }

    /**
     * Disconnect Google account
     */
    public function disconnectGoogle()
    {
        $user = Auth::user();

        $user->update([
            'google_id' => null,
        ]);

        return redirect()->route('leader.profile')
            ->with('success', 'Akun Google berhasil diputus!');
    }

    /**
     * Deactivate account temporarily
     */
    public function deactivateAccount()
    {
        $user = Auth::user();

        $user->update([
            'is_active' => false,
        ]);

        Auth::logout();

        return redirect()->route('login')
            ->with('success', 'Akun Anda telah dinonaktifkan sementara.');
    }

    /**
     * Get available team users (users with role 'team' not yet in any team)
     */
    public function getAvailableTeamUsers()
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->firstOrFail();

        // Get users with role 'team' that are not in any team for this leader
        $availableUsers = User::where('role', 'team')
            ->whereDoesntHave('teams', function ($query) use ($leaderProfile) {
                $query->where('leader_id', $leaderProfile->id);
            })
            ->where('is_active', true)
            ->select('id', 'name', 'email')
            ->get();

        return response()->json($availableUsers);
    }

    /**
     * Export schedule untuk leader
     */
    public function exportSchedule(Request $request)
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->firstOrFail();

        // Filters
        $platform = $request->get('platform');
        $status = $request->get('status');
        $date = $request->get('date');

        $query = Content::where('leader_id', $leaderProfile->id)
            ->with(['contentCategory', 'team.user', 'schedules']);

        // Apply filters
        if ($platform && $platform !== 'all') {
            $query->where('platform', $platform);
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($date) {
            $query->whereHas('schedules', function ($q) use ($date) {
                $q->whereDate('schedule_time', $date);
            });
        }

        $contents = $query->orderBy('created_at', 'desc')->get();

        // Generate CSV
        $fileName = 'schedule_export_leader_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function () use ($contents) {
            $file = fopen('php://output', 'w');

            // Header CSV
            fputcsv($file, [
                'Title',
                'Platform',
                'Category',
                'Team Member',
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
                    $content->team->user->name ?? 'N/A',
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
     * LEADER CANNOT EDIT SCHEDULER - METHOD DISABLED
     * 
     * Leaders are not allowed to edit scheduler content.
     * This method has been disabled to enforce access control.
     * Team members can edit their own content via /team/scheduler/{id}/edit
     */
    public function editScheduler($id)
    {
        // ACCESS DENIED - Leaders cannot edit scheduler
        abort(403, 'Leaders cannot edit scheduler content. Please use the team dashboard to edit your content.');
    }

    /**
     * LEADER CANNOT UPDATE SCHEDULER - METHOD DISABLED
     * 
     * Leaders are not allowed to update scheduler content.
     * This method has been disabled to enforce access control.
     * Team members can update their own content via team routes.
     */
    public function updateScheduler(Request $request, $id)
    {
        // ACCESS DENIED - Leaders cannot update scheduler
        abort(403, 'Leaders cannot update scheduler content. Please use the team dashboard to edit your content.');
    }

    /**
     * Delete content (leader)
     */
    public function deleteScheduler($id)
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->firstOrFail();

        $content = Content::where('leader_id', $leaderProfile->id)->findOrFail($id);

        // delete associated schedules
        Schedule::where('content_id', $content->id)->delete();

        $content->delete();

        return redirect()->route('leader.scheduler')
                        ->with('success', 'Content berhasil dihapus!');
    }
}
