<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use App\Models\Role;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
         $user = Auth::user();
        $user = User::with([
            'receivedMessages',
        ])->findOrFail($user->id);

        $userCount = User::count();
        $activeUserCount = User::where('status', 'Live')->count();
        $inactiveUserCount = User::whereNot('status', 'Live')->count();

        $projectCount = Project::count();
        $activeProjectCount = Project::where('status', 'active')->count();
        $completedProjectCount = Project::where('status', 'completed')->count();
        $onHoldProjectCount = Project::where('status', 'hold')->count();
        $upcomingProjectCount = Project::where('status', 'upcoming')->count();

        $taskCount = Task::count();
        $completedTaskCount = Task::where('status', 'done')->count();
        $pendingTaskCount = Task::where('status', 'pending')->count();
        $ongoingTaskCount = Task::where('status', 'ongoing')->count();
        $onholdTaskCount = Task::where('status', 'hold')->count();

        $roleCount = Role::count();

        try {
            DB::connection()->getPdo();
            $dbStatus = true;
        } catch (\Exception $e) {
            $dbStatus = false;
        }

        $recentAuditLogs = AuditLog::where('event', 'Login')->latest()->take(5)->get();
        $recentUsers = User::latest()->take(5)->get();
        $recentProjects = Project::latest()->take(5)->get();
        $storagePath = storage_path();
        $totalSpace = disk_total_space($storagePath);
        $freeSpace = disk_free_space($storagePath);
        $storageUsage = $totalSpace ? round(($totalSpace - $freeSpace) / 1024 / 1024, 2) : null;
        $storageTotal = $totalSpace ? round($totalSpace / 1024 / 1024, 2) : null;
        $storagePercent = ($totalSpace && $freeSpace) ? round((($totalSpace - $freeSpace) / $totalSpace) * 100, 2) : null;

         $receivedMessages = $user->receivedMessages->sortByDesc('created_at')->take(5);

        $start = Cache::get('app_start_time');
        $uptime = null;

        if ($start) {
            try {
                $startTime = Carbon::parse($start);
                $uptime = $startTime->diffForHumans(Carbon::now(), true); // true = no "ago"
            } catch (\Exception $e) {
                Log::error('Error parsing app_start_time: ' . $e->getMessage());
            }
        }

        $mostActiveUsers = User::withCount('assignedTasks')->orderByDesc('created_at')->take(5)->get();
        $mostActiveProjects = Project::withCount('tasks')->orderByDesc('created_at')->take(5)->get();
        $systemNotifications = AuditLog::whereNot('event', 'Login')->latest()->take(5)->get();

        return view('superadmin.dashboard', [
            'userCount' => $userCount,
            'activeUserCount' => $activeUserCount,
            'inactiveUserCount' => $inactiveUserCount,
            'projectCount' => $projectCount,
            'activeProjectCount' => $activeProjectCount,
            'completedProjectCount' => $completedProjectCount,
            'onHoldProjectCount' => $onHoldProjectCount,
            'upcomingProjectCount' => $upcomingProjectCount,
            'taskCount' => $taskCount,
            'completedTaskCount' => $completedTaskCount,
            'pendingTaskCount' => $pendingTaskCount,
            'ongoingTaskCount' => $ongoingTaskCount,
            'onholdTaskCount' => $onholdTaskCount,
            'roleCount' => $roleCount,
            'recentAuditLogs' => $recentAuditLogs,
            'recentUsers' => $recentUsers,
            'recentProjects' => $recentProjects,
            'storageUsage' => $storageUsage,
            'storageTotal' => $storageTotal,
            'mostActiveUsers' => $mostActiveUsers,
            'mostActiveProjects' => $mostActiveProjects,
            'systemNotifications' => $systemNotifications,
            'dbStatus' => $dbStatus,
            'storagePercent' => $storagePercent,
            'uptime' => $uptime,
            'receivedMessages' => $receivedMessages,
        ]);
    }
}
