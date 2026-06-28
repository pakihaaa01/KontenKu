<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/dashboard';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        // Regenerate session ID
        $request->session()->regenerate();
        
        // Clear any old session data
        Session::forget('login_attempts');
        
        // Check if user is active
        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Akun Anda dinonaktifkan. Hubungi administrator.');
        }

        return $this->redirectBasedOnRole($user);
    }

    private function redirectBasedOnRole($user)
    {
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Login berhasil! Selamat datang Admin.');
            
            case 'leader':
                // Check if leader profile exists
                $leaderProfile = \App\Models\LeadersProfile::where('user_id', $user->id)->first();
                
                if (!$leaderProfile) {
                    \App\Models\LeadersProfile::create([
                        'user_id' => $user->id,
                    ]);
                }
                
                return redirect()->route('leader.dashboard')
                    ->with('success', 'Login berhasil! Selamat datang Leader.');
            
            case 'team':
                return redirect()->route('team.dashboard')
                    ->with('success', 'Login berhasil! Selamat datang Team.');
            
            default:
                return redirect('/')
                    ->with('success', 'Login berhasil!');
        }
    }

    protected function sendFailedLoginResponse(Request $request)
    {
        // Track login attempts
        $attempts = Session::get('login_attempts', 0) + 1;
        Session::put('login_attempts', $attempts);
        
        $errors = [$this->username() => trans('auth.failed')];
        
        // Check if user exists with Google login only
        $user = \App\Models\User::where('email', $request->email)->first();
        
        if ($user && empty($user->password) && $user->google_id) {
            $errors = [
                'email' => 'Akun ini terdaftar dengan Google. Silakan login menggunakan Google.',
                'google_account' => true
            ];
        }

        if ($request->expectsJson()) {
            return response()->json($errors, 422);
        }

        return redirect()->back()
            ->withInput($request->only($this->username(), 'remember'))
            ->withErrors($errors);
    }

    public function logout(Request $request)
    {
        // Clear all session data
        $this->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}