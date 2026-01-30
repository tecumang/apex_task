<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectUser;
use App\Models\Task;
use App\Models\Discussion;
use Illuminate\Support\Facades\Auth;
use App\Helpers\AuditLogger;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class TaskController extends Controller
{
    public function index(Request $request, $projectId)
    {
        try {
            $projectId = Crypt::decrypt($projectId);
        } catch (DecryptException $e) {
            return redirect()->route('employee.projects.index')->withErrors('Invalid project ID.');
        }
        $project = Project::with('tasks')->findOrFail($projectId);
        $assignedUsers = ProjectUser::with('user')
            ->where('project_id', $projectId)
            ->get();

        $user = Auth::user();

        Task::where('project_id', $projectId)
            ->where('status', 'Pending')
            ->whereDate('start_date', '<=', now()->toDateString())
            ->update(['status' => 'Ongoing']);

        $query = Task::where('project_id', $projectId)
            ->where('assigned_to', $user->id)
            ->with(['creator', 'assignee']);

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }

        if ($request->filled('due_date')) {
            $query->whereDate('due_date', '=', $request->due_date);
        }

        if ($request->filled('created_by')) {
            $query->where('created_by', $request->created_by);
        }

        $tasks = $query->latest()->get();

        return view('employee.task.index', compact('project', 'tasks', 'assignedUsers'));
    }

    public function markAsCompleted($id)
    {
        $Task = Task::findOrFail($id);
        $old = $Task->getOriginal();

        if ($Task->status === 'Ongoing') {
            $Task->status = 'Done';
            $Task->end_date = now()->toDateString();
            $Task->save();
            AuditLogger::log_activity('Update', 'Task Complete', $Task->id, $old, $Task);
        }

        return redirect()->back()->with('success', 'Task marked as completed!');
    }

    public function discussion($encryptedId)
    {
        try {
            $id = Crypt::decrypt($encryptedId);
            $task = Task::findOrFail($id);
        } catch (DecryptException $e) {
            abort(403, 'Invalid Task ID');
        }
        $discussions = Discussion::where('task_id', $task->id)
            ->with('user')
            ->get();
        return view('employee.task.discussion', compact('task', 'discussions'));
    }

    public function storeDiscussion(Request $request, $taskId)
    {
        $request->validate([
            'comment' => 'required|string',
            'file_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('file_path')) {
            $image = $request->file('file_path');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('task', $imageName, 'public');
        }

        $task = Task::findOrFail($taskId);

        if ($task->status !== 'Ongoing') {
            return back()->withErrors(['message' => 'Task must be ongoing to add a discussion.']);
        }

        $reply = new Discussion();
        $reply->task_id = $taskId;
        $reply->user_id = Auth::id();
        $reply->comment = $request->comment;
        $reply->file_path = $imagePath;
        $reply->save();

        AuditLogger::log_activity('Create', 'Task Discussion', $reply->id, null, json_encode($reply->toArray()),);

        return back()->with('success', 'Message added successfully.');
    }
}