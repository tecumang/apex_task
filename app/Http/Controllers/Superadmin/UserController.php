<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use App\Helpers\AuditLogger;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $roles = Role::all();
        $statusOptions = ['live', 'suspend', 'expired'];

        $query = User::query()->with('role');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        $users = $query->paginate(10);

        return view('superadmin.users.index', compact('users', 'roles', 'statusOptions'));
    }

    public function create()
    {
        $roles = Role::all();
        $statuses = ['live', 'suspend', 'expired'];
        return view('superadmin.users.create', compact('roles', 'statuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role_id' => 'required',
            'status' => 'required',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'status' => $request->status,
        ]);

        AuditLogger::log_activity('Create', 'User', $user->id, null, json_encode($user->toArray()),);


        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit($encryptedId)
    {
        try {
            $id = Crypt::decrypt($encryptedId);
            $user = User::findOrFail($id);
        } catch (DecryptException $e) {
            abort(403, 'Invalid user ID');
        }

        $roles = Role::all();
        $statuses = ['live', 'suspend', 'expired'];

        return view('superadmin.users.edit', compact('user', 'roles', 'statuses'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'required',
            'status' => 'required',
        ]);

        $old = $user->getOriginal();

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'status' => $request->status,
        ]);


        AuditLogger::log_activity('Update', 'User', $user->id, $old, $user);

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        AuditLogger::log_activity('Delete', 'User', $user->id, $user->toArray(), null);
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }

    public function show(Request $request)
    {
        $roles = Role::all();
        $statusOptions = ['live', 'suspend', 'expired'];

        $query = User::query()->with('role');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        $users = $query->paginate(10);

        return view('superadmin.report.user', compact('users', 'roles', 'statusOptions'));
    }

    public function showReport($encryptedId)
    {
        try {
            $id = Crypt::decrypt($encryptedId);
            $user = User::findOrFail($id);
        } catch (DecryptException $e) {
            abort(403, 'Invalid user ID');
        }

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

        return view('superadmin.report.report', compact('user', 'totalTasks', 'completedTasks', 'pendingTasks', 'discussions', 'filesUploaded'));
    }
}
