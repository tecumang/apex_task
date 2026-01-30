<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\AuditLog;
use App\Models\WorkLog;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('home');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->input('email'))->first();

        if (!$user || !Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors(['error' => 'Invalid credentials.']);
        }

        // 🔒 Check if user status is "live"
        if ($user->status !== 'live') {
            return back()->withErrors(['error' => 'Your account is expired or Suspend. Please contact support.']);
        }

        Auth::login($user, $request->filled('remember'));

        AuditLog::create([
            'user_id'    => $user->id,
            'event'      => 'Login',
            'model'      => 'User',
            'model_id'   => $user->id,
            'old_values' => null,
            'new_values' => json_encode(['logged_in' => true]),
            'url'        => $request->fullUrl(),
            'ip_address' => $request->ip(),
        ]);

        WorkLog::create([
            'user_id' => $user->id,
            'date' => today(),
            'check_in' => now(),
        ]);

        return match ((int) $user->role_id) {
            1 => redirect()->route('superadmin.dashboard'),
            2 => redirect()->route('manager.dashboard'),
            3 => redirect()->route('employee.dashboard'),
            4 => redirect()->route('client.dashboard'),
            default => abort(403, 'Unknown role'),
        };
    }

    public function logout(Request $request)
    {
        $log = WorkLog::where('user_id', Auth::id())
            ->whereDate('date', today())
            ->whereNull('check_out')
            ->firstOrFail();

        $checkOut = now();
        $minutes = $log->check_in->diffInMinutes($checkOut);

        $log->update([
            'check_out' => $checkOut,
            'total_minutes' => $minutes
        ]);
        Auth::logout();
        $request->session()->invalidate();     // Invalidate session
        $request->session()->regenerateToken(); // Prevent CSRF

        return redirect()->route('login');
    }
}
