<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        Project::where('status', 'Upcoming')
            ->whereDate('start_date', '<=', now()->toDateString())
            ->update(['status' => 'Active']);

        $user = Auth::user();

        $query = Project::query()->with('creator');

        $query->whereHas('users', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        });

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
        $users = User::all();

        return view('employee.project.index', compact('projects', 'users'));
    }

    public function assignUsers($encryptedId)
    {
        try {
            $id = Crypt::decrypt($encryptedId);
            $project = Project::findOrFail($id);
        } catch (DecryptException $e) {
            abort(403, 'Invalid Project ID');
        }
        $users = User::all()->groupBy(function ($user) {
            return $user->role->role_name ?? 'Uncategorized';
        });
        $assignedUsers = $project->users()->withPivot('role')->get();

        return view('employee.project.assign_users', compact('project', 'users', 'assignedUsers'))->with('groupedUsers', $users);
    }
}
