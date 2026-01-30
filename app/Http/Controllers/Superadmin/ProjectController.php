<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Models\User;
use App\Helpers\AuditLogger;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class ProjectController extends Controller
{

    public function index(Request $request)
    {
        Project::where('status', 'Upcoming')
            ->whereDate('start_date', '<=', now()->toDateString())
            ->update(['status' => 'Active']);

        $query = Project::query()->with('creator');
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

        if ($request->filled('Target_date')) {
            $query->whereDate('Target_date', '=', $request->Target_date);
        }

        if ($request->filled('created_by')) {
            $query->where('created_by', $request->created_by);
        }

        $projects = $query->latest()->get();

        $users = User::where('status', 'live')->get();

        return view('superadmin.project.index', compact('projects', 'users'));
    }

    public function create()
    {
        // Logic to show the form for creating a new project
        return view('superadmin.project.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:Low,Medium,High',
            'start_date'  => 'required|date',
            'Target_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $currentDate = Carbon::today();

        $status = $startDate->gt($currentDate) ? 'Upcoming' : 'Active';

        $project = new Project();
        $project->title = $validated['title'];
        $project->description = $validated['description'];
        $project->priority = $validated['priority'];
        $project->status = $status;
        $project->start_date = $validated['start_date'];
        $project->target_date = $validated['Target_date'];
        $project->created_by = Auth::id();
        $project->save();

        AuditLogger::log_activity('Create', 'project', $project->id, null, json_encode($project->toArray()),);

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully!');
    }

    public function edit($encryptedId)
    {
        try {
            $id = Crypt::decrypt($encryptedId);
            $project = Project::findOrFail($id);
        } catch (DecryptException $e) {
            abort(403, 'Invalid Project ID');
        }

        return view('superadmin.project.edit', compact('project'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'required|string',
            'priority'     => 'required|in:Low,Medium,High',
            'start_date'   => 'required|date',
            'Target_date'  => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $currentDate = Carbon::today();

        $status = $startDate->gt($currentDate) ? 'Upcoming' : 'Active';

        $project = Project::findOrFail($id);
        $old = $project->getOriginal();
        $project->title = $validated['title'];
        $project->description = $validated['description'];
        $project->priority = $validated['priority'];
        $project->status = $status;
        $project->start_date = $validated['start_date'];
        $project->target_date = $validated['Target_date'];
        $project->save();

        AuditLogger::log_activity('Update', 'Project', $project->id, $old, $project);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully!');
    }

    public function destroy(project $project)
    {
        AuditLogger::log_activity('Delete', 'Project', $project->id, $project->toArray(), null);
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully!');
    }

    public function toggleHold($id)
    {
        $project = Project::findOrFail($id);
        $old = $project->getOriginal();
        if ($project->status !== 'Hold') {
            $project->status = 'Hold';
        } else {
            $today = now()->toDateString();
            $project->status = ($project->start_date > $today) ? 'Upcoming' : 'Active';
        }

        $project->save();
        AuditLogger::log_activity('Update', 'Project Hold/Resume', $project->id, $old, $project);

        return redirect()->back()->with('success', 'Project status updated!');
    }

    public function markAsCompleted($id)
    {
        $project = Project::findOrFail($id);
        $old = $project->getOriginal();

        $incompleteTasks = $project->tasks()->where('status', '!=', 'Done')->count();

        if ($incompleteTasks > 0) {
            return redirect()->back()->with('error', 'Cannot mark as completed. All tasks must be marked as Done.');
        }

        if ($project->status === 'Active') {
            $project->status = 'Completed';
            $project->end_date = now()->toDateString();
            $project->save();
            AuditLogger::log_activity('Update', 'Project Complete', $project->id, $old, $project);
        }

        return redirect()->back()->with('success', 'Project marked as completed!');
    }

    public function assignUsers($encryptedId)
    {
        try {
            $id = Crypt::decrypt($encryptedId);
            $project = Project::findOrFail($id);
        } catch (DecryptException $e) {
            abort(403, 'Invalid Project ID');
        }
        $users = User::where('status', 'live')
            ->with('role') // make sure to eager load the role
            ->get()
            ->groupBy(function ($user) {
                return $user->role->role_name ?? 'Uncategorized';
            });

        $assignedUsers = $project->users()->withPivot('role')->get();

        return view('superadmin.project.assign_users', compact('project', 'users', 'assignedUsers'))->with('groupedUsers', $users);
    }

    public function storeAssignedUsers(Request $request, $id)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'roles' => 'required|array',
        ]);
        $project = Project::findOrFail($id);

        foreach ($request->user_ids as $userId) {
            $role = $request->roles[$userId] ?? null;

            $projectuser = ProjectUser::updateOrCreate(
                [
                    'project_id' => $project->id,
                    'user_id' => $userId,
                ],
                [
                    'role' => $role,
                ]
            );
            AuditLogger::log_activity('Create', 'Assign User in Project', $projectuser->id, null, $projectuser);
        }




        return redirect()->back()->with('success', 'Users assigned to project successfully!');
    }

    public function unassignUser($projectId, $userId)
    {
        $projectuser = ProjectUser::where('project_id', $projectId)
            ->where('user_id', $userId)
            ->first();

        if (!$projectuser) {
            return redirect()->back()->withErrors('User not assigned to this project.');
        }

        $projectuser->delete();

        AuditLogger::log_activity('Update', 'Unassign User in Project', $projectuser->id, $projectuser, null);

        return redirect()->back()->with('success', 'User unassigned from project.');
    }
}
