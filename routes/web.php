<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Superadmin\DashboardController as SuperadminDashboardController;
use App\Http\Controllers\Superadmin\UserController as SuperadminUserController;
use App\Http\Controllers\Superadmin\ProjectController as SuperadminProjectController;
use App\Http\Controllers\Superadmin\TaskController as SuperadminTaskController;
use App\Http\Controllers\Superadmin\DiscussionController as SuperadminDiscussionController;
use App\Http\Controllers\Superadmin\AuditController as SuperadminAuditController;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\Manager\ProjectController as ManagerProjectController;
use App\Http\Controllers\Manager\TaskController as ManagerTaskController;
use App\Http\Controllers\Manager\DiscussionController as ManagerDiscussionController;
use App\Http\Controllers\Manager\WorkinghourController as ManagerWorkinghourController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Employee\ProjectController as EmployeeProjectController;
use App\Http\Controllers\Employee\TaskController as EmployeeTaskController;
use App\Http\Controllers\Employee\DiscussionController as EmployeeDiscussionController;
use App\Http\Controllers\Employee\WorkinghourController as EmployeeWorkinghourController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Superadmin\WorkinghourController as SuperadminWorkinghourController;

Route::get('/', function () {
    return view('landing');
});

Route::controller(AuthController::class)->group(function () {
    Route::get('/Login', 'showLoginForm')->name('login');
    Route::post('/login', 'login')->name('make-login');
    Route::get('/Logout', 'logout')->name('logout');
});

Route::middleware(['auth', 'prevent-back'])->group(function () {
    Route::middleware(['role:1'])->group(function () {
        Route::get('/superadmin/dashboard', [SuperadminDashboardController::class, 'index'])->name('superadmin.dashboard');
        Route::get('/superadmin/users', [SuperadminUserController::class, 'index'])->name('admin.users.index');
        Route::get('/superadmin/users/report', [SuperadminUserController::class, 'show'])->name('admin.users.show');
        Route::get('/superadmin/users/report/{id}', [SuperadminUserController::class, 'showReport'])->name('admin.users.report');
        Route::get('/superadmin/users/create', [SuperadminUserController::class, 'create'])->name('admin.users.create');
        Route::post('/superadmin/users', [SuperadminUserController::class, 'store'])->name('admin.users.store');
        Route::get('/superadmin/users/{id}/edit', [SuperadminUserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/superadmin/users/{user}', [SuperadminUserController::class, 'update'])->name('admin.users.update');
        Route::delete('/superadmin/users/{user}', [SuperadminUserController::class, 'destroy'])->name('admin.users.destroy');
        Route::get('/superadmin/projects', [SuperadminProjectController::class, 'index'])->name('admin.projects.index');
        Route::get('/superadmin/projects/create', [SuperadminProjectController::class, 'create'])->name('admin.projects.create');
        Route::post('/superadmin/projects', [SuperadminProjectController::class, 'store'])->name('superadmin.projects.store');
        Route::get('/superadmin/projects/{id}/edit', [SuperadminProjectController::class, 'edit'])->name('admin.projects.edit');
        Route::put('/superadmin/projects/{project}', [SuperadminProjectController::class, 'update'])->name('superadmin.projects.update');
        Route::delete('/superadmin/projects/destroy/{project}', [SuperadminProjectController::class, 'destroy'])->name('admin.projects.destroy');
        Route::post('/superadmin/projects/{id}/toggle-hold', [SuperadminProjectController::class, 'toggleHold'])
            ->name('superadmin.projects.toggleHold');
        Route::post('/superadmin/projects/{id}/complete', [SuperadminProjectController::class, 'markAsCompleted'])
            ->name('superadmin.projects.complete');
        Route::get('/superadmin/projects/{id}/assign-users', [SuperadminProjectController::class, 'assignUsers'])->name('superadmin.projects.assignUsers');
        Route::post('/superadmin/projects/{id}/assign-users', [SuperadminProjectController::class, 'storeAssignedUsers'])
            ->name('superadmin.projects.storeAssignedUsers');
        Route::delete('/superadmin/projects/{project}/users/{user}/unassigned', [SuperadminProjectController::class, 'unassignUser'])
            ->name('superadmin.projects.unassignUser');
        Route::get('/superadmin/tasks/{id}', [SuperadminTaskController::class, 'index'])->name('admin.tasks.index');
        Route::get('/superadmin/tasks/{projectId}/create', [SuperadminTaskController::class, 'create'])->name('admin.tasks.create');
        Route::post('/superadmin/tasks/{projectId}', [SuperadminTaskController::class, 'store'])->name('superadmin.tasks.store');
        Route::get('/superadmin/tasks/{taskId}/edit', [SuperadminTaskController::class, 'edit'])->name('superadmin.tasks.edit');
        Route::put('/superadmin/tasks/{task}/Update', [SuperadminTaskController::class, 'update'])->name('superadmin.tasks.update');
        Route::post('/superadmin/Task/{id}/toggle-hold', [SuperadminTaskController::class, 'toggleHold'])
            ->name('superadmin.task.toggleHold');
        Route::post('/superadmin/tasks/{id}/complete', [SuperadminTaskController::class, 'markAsCompleted'])
            ->name('superadmin.task.complete');
        Route::delete('/superadmin/task/destroy/{task}', [SuperadminTaskController::class, 'destroy'])->name('superadmin.task.destroy');
        Route::get('/superadmin/tasks/{id}/Discussion', [SuperadminTaskController::class, 'discussion'])->name('superadmin.tasks.discussion');
        Route::post('/superadmin/tasks/{taskId}/discussion', [SuperadminTaskController::class, 'storeDiscussion'])
            ->name('superadmin.tasks.storeDiscussion');
        Route::get('/superadmin/discussion', [SuperadminDiscussionController::class, 'index'])->name('superadmin.discussion.index');
        Route::get('/superadmin/discussion/{id}/user', [SuperadminDiscussionController::class, 'messages'])
            ->name('superadmin.discussion.message');
        Route::post('/superadmin/discussion/{id}/send', [SuperadminDiscussionController::class, 'sendMessage'])
            ->name('superadmin.discussion.sendMessage');
        Route::get('/superadmin/audit-logs', [SuperadminAuditController::class, 'audit'])->name('superadmin.audit.index');
        Route::get('superadmin/database-logs', [SuperadminAuditController::class, 'database'])->name('superadmin.database.logs');
        Route::get('/superadmin/workinghours', [SuperadminWorkinghourController::class, 'index'])->name('superadmin.workinghour.index');
    });

    Route::middleware(['role:2'])->group(function () {
        Route::get('/manager/dashboard', [ManagerDashboardController::class, 'index'])->name('manager.dashboard');
        Route::get('/manager/users/report', [ManagerDashboardController::class, 'showReport'])->name('manager.users.report');
        Route::get('/manager/projects', [ManagerProjectController::class, 'index'])->name('manager.projects.index');
        Route::get('/manager/projects/{id}/edit', [ManagerProjectController::class, 'edit'])->name('manager.projects.edit');
        Route::put('/manager/projects/{project}', [ManagerProjectController::class, 'update'])->name('manager.projects.update');
        Route::post('/manager/projects/{id}/toggle-hold', [ManagerProjectController::class, 'toggleHold'])
            ->name('manager.projects.toggleHold');
        Route::post('/manager/projects/{id}/complete', [ManagerProjectController::class, 'markAsCompleted'])
            ->name('manager.projects.complete');
        Route::get('/manager/projects/{id}/assign-users', [ManagerProjectController::class, 'assignUsers'])->name('manager.projects.assignUsers');
        Route::post('/manager/projects/{id}/assign-users', [ManagerProjectController::class, 'storeAssignedUsers'])
            ->name('manager.projects.storeAssignedUsers');
        Route::get('/manager/tasks/{id}', [ManagerTaskController::class, 'index'])->name('manager.tasks.index');
        Route::get('/manager/tasks/{projectId}/create', [ManagerTaskController::class, 'create'])->name('manager.tasks.create');
        Route::post('/manager/tasks/{projectId}', [ManagerTaskController::class, 'store'])->name('manager.tasks.store');
        Route::get('/manager/tasks/{taskId}/edit', [ManagerTaskController::class, 'edit'])->name('manager.tasks.edit');
        Route::put('/manager/tasks/{task}/Update', [ManagerTaskController::class, 'update'])->name('manager.tasks.update');
        Route::post('/manager/Task/{id}/toggle-hold', [ManagerTaskController::class, 'toggleHold'])
            ->name('manager.task.toggleHold');
        Route::post('/manager/tasks/{id}/complete', [ManagerTaskController::class, 'markAsCompleted'])
            ->name('manager.task.complete');
        Route::delete('/manager/task/destroy/{task}', [ManagerTaskController::class, 'destroy'])->name('manager.task.destroy');
        Route::get('/manager/tasks/{id}/Discussion', [ManagerTaskController::class, 'discussion'])->name('manager.tasks.discussion');
        Route::post('/manager/tasks/{taskId}/discussion', [ManagerTaskController::class, 'storeDiscussion'])
            ->name('manager.tasks.storeDiscussion');
        Route::get('/manager/discussion', [ManagerDiscussionController::class, 'index'])->name('manager.discussion.index');
        Route::get('/manager/discussion/{id}/user', [ManagerDiscussionController::class, 'messages'])
            ->name('manager.discussion.message');
        Route::post('/manager/discussion/{id}/send', [ManagerDiscussionController::class, 'sendMessage'])
            ->name('manager.discussion.sendMessage');
        Route::get('/manager/workinghours', [ManagerWorkinghourController::class, 'index'])->name('manager.workinghour.index');
    });

    Route::middleware(['role:3'])->group(function () {
        Route::get('/employee/dashboard', [EmployeeDashboardController::class, 'index'])->name('employee.dashboard');
        Route::get('/employee/users/report', [EmployeeDashboardController::class, 'showReport'])->name('employee.users.report');
        Route::get('/employee/projects', [EmployeeProjectController::class, 'index'])->name('employee.projects.index');
        Route::get('/employee/projects/{id}/assign-users', [EmployeeProjectController::class, 'assignUsers'])->name('employee.projects.assignUsers');
        Route::get('/employee/tasks/{id}', [EmployeeTaskController::class, 'index'])->name('employee.tasks.index');
        Route::post('/employee/tasks/{id}/complete', [EmployeeTaskController::class, 'markAsCompleted'])
            ->name('employee.task.complete');
        Route::get('/employee/tasks/{id}/Discussion', [EmployeeTaskController::class, 'discussion'])->name('employee.tasks.discussion');
        Route::post('/employee/tasks/{taskId}/discussion', [EmployeeTaskController::class, 'storeDiscussion'])
            ->name('employee.tasks.storeDiscussion');
        Route::get('/employee/discussion', [EmployeeDiscussionController::class, 'index'])->name('employee.discussion.index');
        Route::get('/employee/discussion/{id}/user', [EmployeeDiscussionController::class, 'messages'])
            ->name('employee.discussion.message');
        Route::post('/employee/discussion/{id}/send', [EmployeeDiscussionController::class, 'sendMessage'])
            ->name('employee.discussion.sendMessage');
        Route::get('/employee/workinghours', [EmployeeWorkinghourController::class, 'index'])->name('employee.workinghour.index');
    });

    Route::middleware(['role:4'])->group(function () {
        Route::get('/client/dashboard', [ClientDashboardController::class, 'index'])->name('client.dashboard');
    });
});
