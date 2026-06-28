<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Check if user is active before redirecting to any dashboard
        if (!$user->is_active) {
            Auth::logout();
            
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            
            return response()->view('errors.account-deactivated', [
                'message' => 'Akun Anda telah dinonaktifkan. Hubungi administrator untuk aktivasi kembali.'
            ], 403);
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.index');
        } else if ($user->isLeader()) {
            return redirect()->route('leader.dashboard');
        } else if ($user->isTeam()) {
            return redirect()->route('team.dashboard');
        } else {
            // Default fallback - should not happen with proper role system
            abort(403, 'Unauthorized role.');
        }
    }
}
