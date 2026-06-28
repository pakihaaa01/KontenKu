<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckTeamHierarchy
{
    /**
     * Handle an incoming request untuk memeriksa hierarki leader-team.
     * 
     * - Jika team member, periksa apakah leader mereka masih aktif
     * - Jika leader dinonaktifkan, team member tidak bisa akses dashboard
     * - Jika team member dinonaktifkan, leader tetap bisa akses dashboard
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // Hanya berlaku untuk team members
        if ($user->isTeam()) {
            // Cari team yang dimiliki user ini
            $team = \App\Models\Team::where('user_id', $user->id)->first();
            
            if ($team) {
                // Cari leader dari team ini
                $leaderProfile = \App\Models\LeadersProfile::where('id', $team->leader_id)->first();
                
                if ($leaderProfile) {
                    $leader = \App\Models\User::find($leaderProfile->user_id);
                    
                    // Jika leader tidak aktif, team member tidak bisa akses
                    if (!$leader || !$leader->is_active) {
                        Auth::logout();
                        
                        $request->session()->invalidate();
                        $request->session()->regenerateToken();
                        
                        return response()->view('errors.account-deactivated', [
                            'message' => 'Leader Anda telah dinonaktifkan. Team dashboard tidak dapat diakses saat ini. Hubungi administrator untuk informasi lebih lanjut.'
                        ], 403);
                    }
                }
            }
        }

        return $next($request);
    }
}
