<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AuditLog;
use App\Models\Role;

class AuditController extends Controller
{
    public function audit(Request $request)
    {
        $query = AuditLog::with(['user', 'user.role'])
            ->where('event', 'login');

        if ($request->filled('role')) {
            $query->whereHas('user.role', function ($q) use ($request) {
                $q->where('role_name', $request->role);
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $logs = $query->latest()->get();
        $roles = Role::select('id', 'role_name')->get();

        return view('superadmin.audit.login', compact('logs', 'roles'));
    }



    public function database(Request $request)
    {
        $query = AuditLog::with('user.role')->where('event', '!=', 'Login');

        if ($request->filled('role')) {
            $query->whereHas('user.role', function ($q) use ($request) {
                $q->where('role_name', $request->role);
            });
        }

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $logs = $query->latest()->get();

        $roles = Role::select('id', 'role_name')->get();
        $events = AuditLog::where('event', '!=', 'login')
            ->select('event')
            ->distinct()
            ->pluck('event');

        return view('superadmin.audit.database', compact('logs', 'roles', 'events'));
    }
}
