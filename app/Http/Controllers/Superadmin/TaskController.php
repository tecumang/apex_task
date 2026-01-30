<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectUser;
use App\Models\Task;
use App\Models\Discussion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Models\User;
use App\Helpers\AuditLogger;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Validation\ValidationException;

class TaskController extends Controller
{
    public function index(Request $request, $projectId)
    {
        try {
            $projectId = Crypt::decrypt($projectId);
        } catch (DecryptException $e) {
            return redirect()->route('admin.projects.index')->withErrors('Invalid project ID.');
        }
        $project = Project::with('tasks')->findOrFail($projectId);
        $assignedUsers = ProjectUser::with('user')
            ->where('project_id', $projectId)
            ->get();

        Task::where('project_id', $projectId)
            ->where('status', 'Pending')
            ->whereDate('start_date', '<=', now()->toDateString())
            ->update(['status' => 'Ongoing']);

        $query = Task::where('project_id', $projectId)->with(['creator', 'assignee']);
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

        return view('superadmin.task.index', compact('project', 'tasks', 'assignedUsers'));
    }

    public function create($projectId)
    {
        try {
            $projectId = Crypt::decrypt($projectId);
        } catch (DecryptException $e) {
            return redirect()->route('admin.projects.index')->withErrors('Invalid project ID.');
        }
        $project = Project::findOrFail($projectId);
        $assignedUsers = $project->users()->withPivot('role')->get();
        $users = User::where('status', 'live')->get();
        return view('superadmin.task.add_task', compact('project', 'users', 'assignedUsers'));
    }

    public function store(Request $request, $projectId)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:Low,Medium,High',
            'start_date'  => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'assigned_to' => 'required|exists:users,id',
        ]);

        $project = Project::findOrFail($projectId);

        if (Carbon::parse($validated['start_date'])->lt(Carbon::parse($project->start_date))) {
            throw ValidationException::withMessages([
                'start_date' => 'Task start date cannot be before the project start date (' . Carbon::parse($project->start_date)->format('d M, Y') . ').',
            ]);
        }


        $startDate = Carbon::parse($validated['start_date']);
        $currentDate = Carbon::today();

        $status = $startDate->gt($currentDate) ? 'Pending' : 'Ongoing';

        $Task = new Task();
        $Task->project_id = $projectId;
        $Task->title = $validated['title'];
        $Task->description = $validated['description'];
        $Task->priority = $validated['priority'];
        $Task->status = $status;
        $Task->start_date = $validated['start_date'];
        $Task->due_date = $validated['due_date'];
        $Task->assigned_to = $validated['assigned_to'];
        $Task->created_by = Auth::id();
        $Task->save();

        AuditLogger::log_activity('Create', 'Task', $Task->id, null, json_encode($Task->toArray()),);

        return redirect()->route('admin.tasks.index', encrypt($projectId))->with('success', 'Task created successfully!');
    }

    public function edit($encryptedId)
    {
        try {
            $id = Crypt::decrypt($encryptedId);
            $task = Task::findOrFail($id);
        } catch (DecryptException $e) {
            abort(403, 'Invalid Task ID');
        }
        $project = $task->project;
        $assignedUsers = $project->users()->withPivot('role')->get();
         $users = User::where('status', 'live')->get();
        return view('superadmin.task.edit_task', compact('task', 'users', 'assignedUsers'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:Low,Medium,High',
            'start_date'  => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'assigned_to' => 'required|exists:users,id',
        ]);

        $task = Task::findOrFail($id);
        $old = $task->getOriginal();


        if (Carbon::parse($validated['start_date'])->lt(Carbon::parse($task->project->start_date))) {
            throw ValidationException::withMessages([
                'start_date' => 'Task start date cannot be before the project start date (' . Carbon::parse($task->project->start_date)->format('d M, Y') . ').',
            ]);
        }

        $startDate = Carbon::parse($validated['start_date']);
        $currentDate = Carbon::today();
        $status = $startDate->gt($currentDate) ? 'Pending' : 'Ongoing';
        $task->title = $validated['title'];
        $task->description = $validated['description'];
        $task->priority = $validated['priority'];
        $task->status = $status;
        $task->start_date = $validated['start_date'];
        $task->due_date = $validated['due_date'];
        $task->assigned_to = $validated['assigned_to'];
        $task->save();

        AuditLogger::log_activity('Update', 'Task', $task->id, $old, $task);

        return redirect()->route('admin.tasks.index', encrypt($task->project_id))->with('success', 'Task updated successfully!');
    }

    public function toggleHold($id)
    {
        $Task = Task::findOrFail($id);
        $old = $Task->getOriginal();
        if ($Task->status !== 'Hold') {
            $Task->status = 'Hold';
        } else {
            $today = now()->toDateString();
            $Task->status = ($Task->start_date > $today) ? 'Pending' : 'Ongoing';
        }

        $Task->save();

        AuditLogger::log_activity('Update', 'Tasl Hold/Resume', $Task->id, $old, $Task);

        return redirect()->back()->with('success', 'Task status updated!');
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

    public function destroy(Task $task)
    {
        AuditLogger::log_activity('Delete', 'Task', $task->id, $task->toArray(), null);
        $task->delete();
        return redirect()->back()->with('success', 'Task deleted successfully!');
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
        return view('superadmin.task.discussion', compact('task', 'discussions'));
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
