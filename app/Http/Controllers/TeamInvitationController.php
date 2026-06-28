<?php

namespace App\Http\Controllers;

use App\Models\TeamInvitation;
use App\Models\User;
use App\Models\Team;
use App\Models\LeadersProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\TeamInvitationMail;
use Illuminate\Support\Facades\DB;

class TeamInvitationController extends Controller
{
    /**
     * Send invitation email
     */
    public function sendInvitation(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('TeamInvitationController: sendInvitation called', $request->all());
        // Additional debug: log request headers to help diagnose missing cookies/session
        \Illuminate\Support\Facades\Log::info('TeamInvitationController: headers', $request->headers->all());

        try {
            $user = Auth::user();
            \Illuminate\Support\Facades\Log::info('User: ' . $user->id . ' Role: ' . $user->role);

            // Lazy create LeadersProfile if missing (fix for Google Login users who missed creation)
            $leaderProfile = LeadersProfile::where('user_id', $user->id)->first();
            
            if (!$leaderProfile) {
                \Illuminate\Support\Facades\Log::warning('LeadersProfile missing for user ' . $user->id . '. Attempting to create.');
                
                if ($user->role === 'leader') {
                    $leaderProfile = LeadersProfile::create(['user_id' => $user->id]);
                    \Illuminate\Support\Facades\Log::info('LeadersProfile created ID: ' . $leaderProfile->id);
                } else {
                    \Illuminate\Support\Facades\Log::error('User is not a leader but trying to invite.');
                    return response()->json([
                        'success' => false,
                        'message' => 'Akses ditolak. Anda bukan Leader.'
                    ], 403);
                }
            }
            \Illuminate\Support\Facades\Log::info('Leader Profile ID: ' . $leaderProfile->id);

            $validated = $request->validate([
                'email' => 'required|email',
                'jobdesk' => 'required|string',
                'readable_password' => 'required|string|min:6',
            ]);
            \Illuminate\Support\Facades\Log::info('Validation passed', $validated);

            // Check team slot availability
            $currentTeamCount = Team::where('leader_id', $leaderProfile->id)->count();
            if ($currentTeamCount >= 5) {
                \Illuminate\Support\Facades\Log::warning('Team limit reached');
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah mencapai batas maksimal team member (5 orang).'
                ], 400);
            }

            // Check if email already exists as user with team role
            $existingUser = User::where('email', $validated['email'])->first();
            if ($existingUser) {
                // Check if user already in a team
                $existingTeam = Team::where('user_id', $existingUser->id)->first();
                if ($existingTeam) {
                    \Illuminate\Support\Facades\Log::warning('User already in team');
                    return response()->json([
                        'success' => false,
                        'message' => 'Email ini sudah menjadi team member.'
                    ], 400);
                }
                
                // Check if user has team role
                if ($existingUser->role !== 'team') {
                    \Illuminate\Support\Facades\Log::warning('User has different role');
                    return response()->json([
                        'success' => false,
                        'message' => 'Email ini sudah terdaftar dengan role yang berbeda.'
                    ], 400);
                }
            }

            // Check if there's a pending invitation
            $existingInvitation = TeamInvitation::where('email', $validated['email'])
                ->where('leader_id', $leaderProfile->id)
                ->where('status', 'pending')
                ->first();

            if ($existingInvitation && !$existingInvitation->isExpired()) {
                \Illuminate\Support\Facades\Log::warning('Invitation already pending');
                return response()->json([
                    'success' => false,
                    'message' => 'Invitation sudah dikirim ke email ini. Silakan cek email Anda.'
                ], 400);
            }

            // Create invitation token
            $token = Str::random(64);
            
            \Illuminate\Support\Facades\Log::info('Creating invitation record...');
            
            // Save invitation data
            $invitation = TeamInvitation::create([
                'leader_id' => $leaderProfile->id,
                'email' => $validated['email'],
                'token' => $token,
                'data' => [
                    'jobdesk' => $validated['jobdesk'],
                    'readable_password' => $validated['readable_password'],
                    'leader_name' => $user->name,
                ],
                'expires_at' => now()->addDays(7),
                'status' => 'pending' // Explicitly set status
            ]);
            \Illuminate\Support\Facades\Log::info('Invitation created with ID: ' . $invitation->id);

            // Send invitation email
            try {
                \Illuminate\Support\Facades\Log::info('Attempting to send email...');
                Mail::to($validated['email'])->send(new TeamInvitationMail($invitation));
                \Illuminate\Support\Facades\Log::info('Email sent successfully');
                
                return response()->json([
                    'success' => true,
                    'message' => 'Invitation berhasil dikirim ke email ' . $validated['email']
                ]);
                
            } catch (\Exception $e) {
                // Log error
                \Illuminate\Support\Facades\Log::error('Team Invitation Email Error: ' . $e->getMessage());
                
                // Update status to failed so we have record
                $invitation->status = 'failed';
                $invitation->save();
                
                return response()->json([
                    'success' => false,
                    'message' => 'Invitation berhasil dibuat tetapi GAGAL mengirim email. Error: ' . $e->getMessage() . '. Silakan cek konfigurasi email Anda.'
                ], 500);
            }

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('General Error in sendInvitation: ' . $e->getMessage());
            \Illuminate\Support\Facades\Log::error($e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show invitation acceptance page
     */
    public function showInvitation($token)
    {
        $invitation = TeamInvitation::where('token', $token)->firstOrFail();
        
        if (!$invitation->isPending()) {
            return view('auth.invitation-expired', compact('invitation'));
        }

        return view('auth.accept-invitation', compact('invitation'));
    }

    /**
     * Process invitation acceptance
     */
    public function acceptInvitation(Request $request, $token)
    {
        \Illuminate\Support\Facades\Log::info('TeamInvitationController: acceptInvitation called', $request->all());

        $invitation = TeamInvitation::where('token', $token)->firstOrFail();
        
        if (!$invitation->isPending()) {
            return redirect()->route('invitation.expired', $token);
        }

        DB::beginTransaction();
        \Illuminate\Support\Facades\Log::info('TeamInvitationController: before try, invitation id ' . $invitation->id);
        try {
            // Check if user already exists
            $user = User::where('email', $invitation->email)->first();
            \Illuminate\Support\Facades\Log::info('TeamInvitationController: found existing user', ['user' => $user ? $user->id : null]);
            
            if (!$user) {
                // Create new user
                $user = User::create([
                    'name' => $request->input('name', explode('@', $invitation->email)[0]), // Default name from email
                    'email' => $invitation->email,
                    'password' => Hash::make(Str::random(16)), // Random password, user can change later
                    'role' => 'team',
                    'email_verified_at' => now(), // Auto verify since invited by leader
                    'is_active' => true,
                ]);
                \Illuminate\Support\Facades\Log::info('TeamInvitationController: created user', ['id' => $user->id]);
            } else {
                // Update existing user to team role if needed
                if ($user->role !== 'team') {
                    $user->update(['role' => 'team']);
                    \Illuminate\Support\Facades\Log::info('TeamInvitationController: updated user role to team', ['id' => $user->id]);
                }
            }

            // Create team record
            $team = Team::create([
                'leader_id' => $invitation->leader_id,
                'user_id' => $user->id,
                'jobdesk' => $invitation->data['jobdesk'],
                'readable_password' => $invitation->data['readable_password'],
            ]);
            \Illuminate\Support\Facades\Log::info('TeamInvitationController: created team', ['id' => $team->id]);

            // Update invitation status
            $invitation->update([
                'status' => 'accepted',
                'data' => array_merge($invitation->data, [
                    'accepted_at' => now(),
                    'user_id' => $user->id,
                    'team_id' => $team->id,
                ]),
            ]);
            \Illuminate\Support\Facades\Log::info('TeamInvitationController: updated invitation', ['id' => $invitation->id, 'status' => $invitation->status]);

            DB::commit();

            // Auto login the user
            Auth::login($user);
            \Illuminate\Support\Facades\Log::info('TeamInvitationController: logged in user', ['id' => $user->id]);
            // Regenerate session to ensure authentication persists across redirects
            $request->session()->regenerate();

            \Illuminate\Support\Facades\Log::info('TeamInvitationController: team.dashboard route', ['url' => route('team.dashboard')]);

            // Use explicit path redirect to avoid middleware-side redirections during tests
            return redirect('/team/dashboard')
                           ->with('success', 'Selamat datang! Anda telah bergabung dengan tim.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('TeamInvitationController: acceptInvitation error: ' . $e->getMessage());
            \Illuminate\Support\Facades\Log::error($e->getTraceAsString());

            return redirect()->back()
                           ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Cancel invitation
     */
    public function cancelInvitation($id)
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->firstOrFail();
        
        $invitation = TeamInvitation::where('id', $id)
            ->where('leader_id', $leaderProfile->id)
            ->firstOrFail();

        $invitation->update(['status' => 'cancelled']);

        return redirect()->route('leader.teams')
                       ->with('success', 'Invitation berhasil dibatalkan.');
    }
}