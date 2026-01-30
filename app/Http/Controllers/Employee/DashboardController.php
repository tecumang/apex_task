<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $user = User::with([
            'projects',
            'assignedTasks',
            'discussions',
            'receivedMessages',
        ])->findOrFail($user->id);

        $projectCount = $user->projects->count();
        $taskCount = $user->assignedTasks->count();
        $completedTaskCount = $user->assignedTasks->where('status', 'Done')->count();
        $pendingTaskCount = $user->assignedTasks->where('status', 'Pending')->count();
        $ongoingTaskCount = $user->assignedTasks->where('status', 'Ongoing')->count();
        $onHoldTaskCount = $user->assignedTasks->where('status', 'Hold')->count();

        $discussionCount = $user->discussions->count();
        $filesUploadedCount = $user->discussions->whereNotNull('file_path')->count();

        $recentTasks = $user->assignedTasks->sortByDesc('created_at')->take(5);
        $recentDiscussions = $user->discussions->sortByDesc('created_at')->take(5);


        $totalTasks = $user->assignedTasks->count();
        $completedTasks = $user->assignedTasks->where('status', 'Done')->count();
        $receivedMessages = $user->receivedMessages->sortByDesc('created_at')->take(5);

        return view('employee.dashboard', [
            'user' => $user,
            'projectCount' => $projectCount,
            'taskCount' => $taskCount,
            'completedTaskCount' => $completedTaskCount,
            'pendingTaskCount' => $pendingTaskCount,
            'ongoingTaskCount' => $ongoingTaskCount,
            'onHoldTaskCount' => $onHoldTaskCount,
            'discussionCount' => $discussionCount,
            'filesUploadedCount' => $filesUploadedCount,
            'recentTasks' => $recentTasks,
            'recentDiscussions' => $recentDiscussions,
            'totalTasks' => $totalTasks,
            'completedTasks' => $completedTasks,
            'receivedMessages' => $receivedMessages,
        ]);
    }

    public function showReport()
    {
        $user = Auth::user();

        $user = User::with([
            'projects',
            'assignedTasks',
            'discussions',
        ])->findOrFail($user->id);

        $totalTasks = $user->assignedTasks->count();
        $completedTasks = $user->assignedTasks->where('status', 'Done')->count();
        $pendingTasks = $totalTasks - $completedTasks;
        $discussions = $user->discussions->count();
        $filesUploaded = $user->discussions->whereNotNull('file_path')->count();

        return view('employee.report', compact('user', 'totalTasks', 'completedTasks', 'pendingTasks', 'discussions', 'filesUploaded'));
    }
}
