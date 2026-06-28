<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LeadersProfile;
use App\Models\Team;

class CheckTeamLimit
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        $leaderProfile = LeadersProfile::where('user_id', $user->id)->first();
        
        if ($leaderProfile) {
            $currentTeamCount = Team::where('leader_id', $leaderProfile->id)->count();
            
            if ($currentTeamCount >= 5 && $request->route()->getName() === 'leader.teams.add') {
                return redirect()->route('leader.teams')
                               ->with('error', 'Anda sudah mencapai batas maksimal team member (5 orang).');
            }
        }

        return $next($request);
    }
}