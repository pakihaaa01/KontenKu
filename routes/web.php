<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaderController;
use App\Http\Controllers\LeaderControllerFixed;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\SimpleUpdateController;
use App\Http\Controllers\TeamInvitationController;
use App\Http\Controllers\DebugController;
use App\Models\TeamInvitation;


Route::get('/', function () {
    return view('home');
});

// Role-based dashboard route - redirects based on user role
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified', 'check.user.active'])->name('dashboard');

Route::middleware('auth', 'check.user.active')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ADMIN ROUTES - Only accessible by admin role
    Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin', 'check.user.active'])->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users/{id}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('users.toggle-status');
        
        // Kategori Management
        Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
        Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
        Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
        
        // Niche Management
        Route::get('/niches', [AdminController::class, 'niches'])->name('niches');
        Route::post('/niches', [AdminController::class, 'storeNiche'])->name('niches.store');
        Route::put('/niches/{id}', [AdminController::class, 'updateNiche'])->name('niches.update');
        Route::delete('/niches/{id}', [AdminController::class, 'deleteNiche'])->name('niches.delete');
    });
});

Route::prefix('leader')->name('leader.')->middleware(['auth', 'check.user.active'])->group(function () {
    Route::get('/dashboard', [LeaderController::class, 'dashboard'])->name('dashboard');
    
    // Scheduler Routes - LEADER VIEW ONLY (NO EDIT PERMISSION)
    Route::get('/scheduler', [LeaderController::class, 'scheduler'])->name('scheduler');
    Route::get('/scheduler/export', [LeaderController::class, 'exportSchedule'])->name('scheduler.export');
    // LEADER CANNOT EDIT SCHEDULER - ONLY VIEW AND EXPORT
    // Routes for editing scheduler have been removed to prevent leader access
    // Team members can edit their own content via /team/scheduler/{id}/edit

    // Teams & Tasks Routes
    // Teams Routes
    Route::get('/teams', [LeaderController::class, 'teams'])->name('teams');
    Route::get('/teams/add', [LeaderController::class, 'showAddTeam'])->name('teams.add')->middleware('check.team.limit');
    Route::post('/teams', [LeaderController::class, 'storeTeam'])->name('teams.store');
    Route::put('/teams/{id}', [LeaderController::class, 'updateTeam'])->name('teams.update');
    Route::delete('/teams/{id}', [LeaderController::class, 'deleteTeam'])->name('teams.delete');
    
    Route::get('/tasks/assign', [LeaderController::class, 'showAssignTaskForm'])->name('tasks.assign');
    Route::post('/tasks', [LeaderController::class, 'storeTask'])->name('tasks.store');
    Route::put('/tasks/{id}', [LeaderController::class, 'updateTask'])->name('tasks.update');
    Route::delete('/tasks/{id}', [LeaderController::class, 'deleteTask'])->name('tasks.delete');
    
    // Profile Routes
    Route::get('/profile', [LeaderController::class, 'profile'])->name('profile');
    Route::put('/profile', [LeaderController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [LeaderController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/connect-google', [LeaderController::class, 'connectGoogle'])->name('profile.connect-google');
    Route::post('/profile/disconnect-google', [LeaderController::class, 'disconnectGoogle'])->name('profile.disconnect-google');
    Route::post('/profile/deactivate', [LeaderController::class, 'deactivateAccount'])->name('profile.deactivate');

    // API Routes for AJAX
    Route::get('/api/available-team-users', [LeaderController::class, 'getAvailableTeamUsers'])->name('api.available-team-users');

    Route::post('/teams/invite', [TeamInvitationController::class, 'sendInvitation'])->name('teams.invite');
    Route::post('/teams/invitation/{id}/cancel', [TeamInvitationController::class, 'cancelInvitation'])->name('teams.invitation.cancel');
});

Route::prefix('team')->name('team.')->middleware(['auth', 'role:team', 'check.user.active', 'check.team.hierarchy'])->group(function () {
    Route::get('/dashboard', [TeamController::class, 'dashboard'])->name('dashboard');
    Route::get('/tasks', [TeamController::class, 'tasks'])->name('tasks');
    Route::get('/generator', [TeamController::class, 'generator'])->name('generator');
    Route::get('/profile', [TeamController::class, 'profile'])->name('profile');
    Route::put('/profile', [TeamController::class, 'updateProfile'])->name('profile.update');
    
    // Scheduler Routes untuk Team (dengan prefix team-scheduler untuk avoid conflict)
    Route::get('/scheduler', [TeamController::class, 'scheduler'])->name('scheduler');
    Route::get('/scheduler/create', [TeamController::class, 'createContent'])->name('content.create');
    Route::get('/scheduler/{id}/edit', [TeamController::class, 'editContent'])->name('content.edit');
    Route::post('/scheduler', [TeamController::class, 'storeContent'])->name('content.store');
    Route::put('/scheduler/{id}', [TeamController::class, 'updateContent'])->name('content.update');
    Route::delete('/scheduler/{id}', [TeamController::class, 'deleteContent'])->name('content.delete');
    Route::get('/scheduler/export', [TeamController::class, 'exportSchedule'])->name('content.export');
    
    // Content Detail Endpoint (untuk modal detail)
    Route::get('/scheduler/{id}/detail', [TeamController::class, 'getContentDetail'])->name('content.detail');
    
    // WhatsApp Reminder Routes
    Route::post('/scheduler/{contentId}/reminder', [TeamController::class, 'setupReminder'])->name('reminder.setup');
    Route::post('/reminders/{reminderId}/trigger', [TeamController::class, 'triggerReminder'])->name('reminder.trigger');
    Route::get('/scheduler/{contentId}/reminders/status', [TeamController::class, 'getReminderStatus'])->name('reminder.status');
});

// Invitation Routes (public)
Route::get('/invitation/{token}', [TeamInvitationController::class, 'showInvitation'])->name('invitation.show');
Route::post('/invitation/{token}/accept', [TeamInvitationController::class, 'acceptInvitation'])->name('invitation.accept');
Route::get('/invitation/{token}/expired', function($token) {
    $invitation = TeamInvitation::where('token', $token)->firstOrFail();
    return view('auth.invitation-expired', compact('invitation'));
})->name('invitation.expired');

// Debug route (local only) to inspect incoming request headers, cookies & auth state
Route::get('/debug/request-info', function (\Illuminate\Http\Request $request) {
    if (!app()->environment('local')) {
        abort(404);
    }

    return response()->json([
        'authenticated' => \Illuminate\Support\Facades\Auth::check(),
        'user' => \Illuminate\Support\Facades\Auth::check() ? \Illuminate\Support\Facades\Auth::user()->only('id', 'email', 'name') : null,
        'headers' => $request->headers->all(),
        'session_cookie' => $request->cookie(config('session.cookie')),
        'session_id' => session()->getId(),
        'csrf_token' => csrf_token(),
    ]);
})->name('debug.request-info');

// Team content update debug route
Route::post('/debug/team-content-update', function (\Illuminate\Http\Request $request) {
    if (!app()->environment('local')) {
        abort(404);
    }

    return response()->json([
        'method' => $request->method(),
        'url' => $request->url(),
        'all_data' => $request->all(),
        'files' => $request->allFiles(),
        'authenticated' => \Illuminate\Support\Facades\Auth::check(),
        'user' => \Illuminate\Support\Facades\Auth::check() ? \Illuminate\Support\Facades\Auth::user()->only('id', 'email', 'role') : null,
        'csrf_token' => csrf_token(),
        'session_id' => session()->getId(),
        'headers' => $request->headers->all(),
    ]);
})->middleware(['auth', 'role:team', 'check.user.active', 'check.team.hierarchy'])->name('debug.team-content-update');

// BRAND NEW SIMPLE UPDATE ROUTE - Bypasses all existing logic
Route::post('/simple-update/{id}', function (\Illuminate\Http\Request $request, $id) {
    if (!app()->environment('local')) {
        abort(404);
    }

    // Minimal authentication check
    if (!\Illuminate\Support\Facades\Auth::check()) {
        return response()->json(['error' => 'Not authenticated'], 401);
    }

    $user = \Illuminate\Support\Facades\Auth::user();
    
    // Minimal team check
    $team = \App\Models\Team::where('user_id', $user->id)->first();
    if (!$team) {
        return response()->json(['error' => 'No team found'], 403);
    }

    // Find content
    $content = \App\Models\Content::where('team_id', $team->id)->find($id);
    if (!$content) {
        return response()->json(['error' => 'Content not found'], 404);
    }

    // Minimal update
    $content->title = $request->input('title', $content->title);
    $content->platform = $request->input('platform', $content->platform);
    $content->description = $request->input('description', $content->description);
    $content->status = $request->input('status', $content->status);
    $content->updated_at = now();

    $result = $content->save();

    return response()->json([
        'success' => $result,
        'message' => $result ? 'Updated successfully' : 'Update failed',
        'content_id' => $id,
        'old_title' => $content->getOriginal('title'),
        'new_title' => $content->title,
        'updated_at' => $content->updated_at
    ]);

})->middleware(['auth', 'role:team', 'check.user.active', 'check.team.hierarchy'])->name('simple.update');

// Debug route for leader simple update
Route::prefix('leader')->name('leader.')->middleware(['auth'])->group(function () {
    Route::post('/debug-simple-update/{id}', [DebugController::class, 'simpleUpdate'])->name('debug.simple.update');
});

// Test routes for debugging
Route::get('/test-leader-debug', function () {
    return view('test_leader_debug');
})->middleware(['auth']);

// Test route with enhanced controller
Route::prefix('leader')->name('leader.')->middleware(['auth'])->group(function () {
    Route::put('/scheduler-enhanced/{id}', [LeaderControllerFixed::class, 'updateScheduler'])->name('scheduler.enhanced');
});

// Simple update test route for team content
Route::prefix('team')->name('team.')->middleware(['auth', 'role:team', 'check.user.active', 'check.team.hierarchy'])->group(function () {
    Route::put('/simple-update/{id}', [SimpleUpdateController::class, 'simpleUpdate'])->name('simple-update');

    Route::get('/test-simple/{id}', function($id) {
        $user = auth()->user();
        $team = \App\Models\Team::where('user_id', $user->id)->firstOrFail();
        $content = \App\Models\Content::where('team_id', $team->id)->findOrFail($id);
        
        return view('test_simple_update', compact('content'));
    })->name('test-simple');
});

// Test Gemini API (temporary - remove after testing)
Route::get('/test-gemini-debug', function () {
    try {
        $service = new \App\Services\GeminiService();
        
        \Log::info('Testing Gemini API...');
        
        $result = $service->generateFromRequest('tutorial programming populer', 'instagram', 2);
        
        \Log::info('Result:', $result);
        
        return response()->json([
            'success' => true,
            'count' => count($result),
            'data' => $result
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Test Error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'trace' => explode("\n", $e->getTraceAsString())
        ], 500);
    }
});


require __DIR__.'/auth.php';
