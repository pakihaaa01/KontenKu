<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LeadersProfile;
use App\Models\Team;
use App\Models\TeamInvitation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\Request;

class GoogleAuthController extends Controller
{
    public function redirectToGoogle()
    {
        // Clear any existing session data
        session()->forget('socialite_state');

        try {
            return Socialite::driver('google')
                ->scopes(['openid', 'profile', 'email'])
                ->with(['prompt' => 'select_account'])
                ->redirect();
        } catch (\Exception $e) {
            \Log::error('Google OAuth Redirect Error: ' . $e->getMessage());
            return redirect()->route('login')
                ->with('error', 'Terjadi kesalahan saat redirect ke Google. Silakan coba lagi.');
        }
    }

    // app/Http/Controllers/Auth/GoogleAuthController.php
    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $invitationToken = $request->get('invitation');

            // Cari user berdasarkan email Google
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // User sudah ada, update google_id jika belum ada
                if (empty($user->google_id)) {
                    $user->update(['google_id' => $googleUser->getId()]);
                }

                // Cek jika ada invitation token
                if ($invitationToken) {
                    $this->processInvitationWithGoogle($user, $invitationToken);
                }
            } else {
                // Buat user baru
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => Hash::make(Str::random(24)),
                    'role' => 'leader', // Default role leader jika bukan invitation
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]);

                // Cek jika ada invitation token
                if ($invitationToken) {
                    $this->processInvitationWithGoogle($user, $invitationToken);
                }
            }

            // Login user
            Auth::login($user);

            return $this->redirectBasedOnRole($user);
        } catch (\Exception $e) {
            \Log::error('Google OAuth Error: ' . $e->getMessage());
            return redirect()->route('login')
                ->with('error', 'Terjadi kesalahan saat login dengan Google. Silakan coba lagi.');
        }
    }

    private function processInvitationWithGoogle(User $user, $invitationToken)
    {
        $invitation = TeamInvitation::where('token', $invitationToken)
            ->where('email', $user->email)
            ->where('status', 'pending')
            ->first();

        if ($invitation && !$invitation->isExpired()) {
            // Update user role to team
            $user->update(['role' => 'team']);

            // Create team record
            Team::create([
                'leader_id' => $invitation->leader_id,
                'user_id' => $user->id,
                'jobdesk' => $invitation->data['jobdesk'],
                'readable_password' => $invitation->data['readable_password'],
            ]);

            // Update invitation status
            $invitation->update([
                'status' => 'accepted',
                'data' => array_merge($invitation->data, [
                    'accepted_at' => now(),
                    'user_id' => $user->id,
                    'via_google' => true,
                ]),
            ]);
        }
    }

    private function redirectBasedOnRole($user)
    {
        switch ($user->role) {
            case 'admin':
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Login berhasil! Selamat datang Admin.');

            case 'leader':
                // Check if leader profile exists
                $leaderProfile = LeadersProfile::where('user_id', $user->id)->first();

                if (!$leaderProfile) {
                    LeadersProfile::create([
                        'user_id' => $user->id,
                    ]);
                }

                return redirect()->intended(route('leader.dashboard'))
                    ->with('success', 'Login berhasil! Selamat datang Leader.');

            case 'team':
                return redirect()->intended(route('team.dashboard'))
                    ->with('success', 'Login berhasil! Selamat datang Team.');

            default:
                return redirect()->intended('/')
                    ->with('success', 'Login berhasil!');
        }
    }
}
