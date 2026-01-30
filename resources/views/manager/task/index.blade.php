@extends('manager.layout.app')

@section('title', 'Apex Task - Projects Task')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <!-- Header Section -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary rounded-circle p-3 me-3">
                            <i class="fas fa-project-diagram text-white"></i>
                        </div>
                        <div>
                            <h2 class="mb-0 text-dark fw-bold">All Tasks of Project- {{ $project->title }}
                                ID#{{ $project->id }}</h2>
                            <p class="text-muted mb-0">Manage and track your project Task</p>
                        </div>
                    </div>
                    <div>
                        <a href="{{ route('manager.tasks.create', encrypt($project->id)) }}"
                            class="btn btn-primary btn-lg shadow">
                            <i class="fas fa-plus me-2"></i>New Task
                        </a>
                    </div>
                </div>

                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb bg-light rounded px-3 py-2">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Project</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Task</li>
                    </ol>
                </nav>

                <!-- Alert Messages -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4 mb-4"
                        role="alert">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-1 fw-semibold">Success!</h6>
                                <p class="mb-0">{{ session('success') }}</p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-4 mb-4"
                        role="alert">
                        <div class="d-flex align-items-center">
                            <div class="bg-danger bg-opacity-10 rounded-circle p-2 me-3">
                                <i class="fas fa-exclamation-triangle text-danger"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-1 fw-semibold">Error!</h6>
                                <p class="mb-0">{{ session('error') }}</p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif

                <!-- Advanced Filters Card -->
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-header bg-gradient-primary text-white rounded-top-4 py-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-filter me-2"></i>
                                <h5 class="mb-0">Advanced Filters</h5>
                            </div>
                            <button class="btn btn-sm btn-outline-light" type="button" data-bs-toggle="collapse"
                                data-bs-target="#filterCollapse" aria-expanded="false">
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>
                    </div>
                    <div class="collapse show" id="filterCollapse">
                        <div class="card-body p-4">
                            <form method="GET" class="filter-form">
                                <div class="row g-3">
                                    <div class="col-lg-2 col-md-4 col-sm-6">
                                        <label class="form-label fw-semibold text-dark">
                                            <i class="fas fa-flag me-1"></i>Priority
                                        </label>
                                        <select name="priority" class="form-select border-2">
                                            <option value="">All Priorities</option>
                                            <option value="Low" {{ request('priority') == 'Low' ? 'selected' : '' }}>🟢
                                                Low</option>
                                            <option value="Medium" {{ request('priority') == 'Medium' ? 'selected' : '' }}>
                                                🟡 Medium</option>
                                            <option value="High" {{ request('priority') == 'High' ? 'selected' : '' }}>🔴
                                                High</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-2 col-md-4 col-sm-6">
                                        <label class="form-label fw-semibold text-dark">
                                            <i class="fas fa-tasks me-1"></i>Status
                                        </label>
                                        <select name="status" class="form-select border-2">
                                            <option value="">All Status</option>
                                            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>
                                                📅 Pending</option>
                                            <option value="Ongoing" {{ request('status') == 'Ongoing' ? 'selected' : '' }}>
                                                🚀
                                                Ongoing</option>
                                            <option value="Hold" {{ request('status') == 'Hold' ? 'selected' : '' }}>⏸️
                                                Hold</option>
                                            <option value="Done" {{ request('status') == 'Done' ? 'selected' : '' }}>✅
                                                Done
                                            </option>
                                        </select>
                                    </div>

                                    <div class="col-lg-2 col-md-4 col-sm-6">
                                        <label class="form-label fw-semibold text-dark">
                                            <i class="fas fa-calendar-alt me-1"></i>Start Date (From)
                                        </label>
                                        <input type="date" name="start_date" class="form-control border-2"
                                            value="{{ request('start_date') }}">
                                    </div>

                                    <div class="col-lg-2 col-md-4 col-sm-6">
                                        <label class="form-label fw-semibold text-dark">
                                            <i class="fas fa-calendar-alt me-1"></i>End Date (To)
                                        </label>
                                        <input type="date" name="end_date" class="form-control border-2"
                                            value="{{ request('end_date') }}">
                                    </div>

                                    <div class="col-lg-2 col-md-4 col-sm-6">
                                        <label class="form-label fw-semibold text-dark">
                                            <i class="fas fa-calendar-check me-1"></i>Target Date
                                        </label>
                                        <input type="date" name="due_date" class="form-control border-2"
                                            value="{{ request('due_date') }}">
                                    </div>

                                    <div class="col-lg-2 col-md-4 col-sm-6">
                                        <label class="form-label fw-semibold text-dark">
                                            <i class="fas fa-user me-1"></i>Created By
                                        </label>
                                        <select name="created_by" class="form-select border-2">
                                            <option value="">All Users</option>
                                            @foreach ($assignedUsers as $user)
                                                <option value="{{ $user->user->id }}"
                                                    {{ request('created_by') == $user->user->id ? 'selected' : '' }}>
                                                    {{ $user->user->name }} - ({{ ucfirst($user->role) }})

                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="d-flex gap-2 justify-content-end flex-wrap">
                                            <button type="submit" class="btn btn-primary px-4">
                                                <i class="fas fa-search me-2"></i>Apply Filters
                                            </button>
                                            <a href="{{ route('manager.tasks.index', encrypt($project->id)) }}"
                                                class="btn btn-outline-secondary px-4">
                                                <i class="fas fa-times me-2"></i>Clear Filters
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Projects Table Card -->
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-light border-0 rounded-top-4 py-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-table text-primary me-2"></i>
                                <h5 class="mb-0 text-dark fw-semibold">Tasks Overview</h5>
                            </div>
                            <div class="badge bg-primary fs-6">{{ count($tasks) }} Tasks</div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="datatable">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="p-2">#</th>
                                        <th class="p-2">
                                            <i class="fas fa-heading me-1"></i>Title
                                        </th>
                                        <th class="p-2">
                                            <i class="fas fa-align-left me-1"></i>Description
                                        </th>
                                        <th class="p-2">
                                            <i class="fas fa-flag me-1"></i>Priority
                                        </th>
                                        <th class="p-2">
                                            <i class="fas fa-tasks me-1"></i>Status
                                        </th>
                                        <th class="p-2">
                                            <i class="fas fa-calendar-alt me-1"></i>Start Date
                                        </th>
                                        <th class="p-2">
                                            <i class="fas fa-calendar-check me-1"></i>Target Date
                                        </th>
                                        <th class="p-2">
                                            <i class="fas fa-calendar-times me-1"></i>End Date
                                        </th>
                                        <th class="p-2">
                                            <i class="fas fa-clock me-1"></i>Schedule Overrun
                                        </th>
                                        <th class="p-2">
                                            <i class="fas fa-user me-1"></i>Created By
                                        </th>
                                        <th class="p-2">
                                            <i class="fas fa-plus me-1"></i>Created At
                                        </th>
                                        <th class="p-2">
                                            <i class="fas fa-edit me-1"></i>Assigned to
                                        </th>
                                        <th class="px-3 py-3 no-export">
                                            <i class="fas fa-cogs me-1"></i>Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tasks as $project)
                                        <tr class="border-bottom">
                                            <td class="p-2">
                                                <div class="fw-bold text-primary">#{{ $loop->iteration }}</div>
                                            </td>
                                            <td class="p-2">
                                                <div class="fw-semibold text-dark">{{ $project->title }}</div>
                                            </td>
                                            <td class="p-2">
                                                <div class="text-truncate" style="max-width: 200px;"
                                                    title="{{ $project->description }}">
                                                    {{ $project->description }}
                                                </div>
                                            </td>
                                            <td class="p-2">
                                                <span
                                                    class="badge rounded-pill px-3 py-2 fw-semibold
                                                @if ($project->priority === 'High') bg-danger text-white
                                                @elseif($project->priority === 'Medium') bg-warning text-dark
                                                @else bg-success text-white @endif">
                                                    @if ($project->priority === 'High')
                                                        🔴
                                                    @elseif($project->priority === 'Medium')
                                                        🟡
                                                    @else
                                                        🟢
                                                    @endif
                                                    {{ $project->priority }}
                                                </span>
                                            </td>
                                            <td class="p-2">
                                                <span
                                                    class="badge rounded-pill px-3 py-2 fw-semibold
                                                @if ($project->status === 'Done') bg-success text-white
                                                @elseif($project->status === 'Ongoing') bg-primary text-white
                                                @elseif($project->status === 'Pending') bg-info text-white
                                                @else bg-secondary text-white @endif">
                                                    @if ($project->status === 'Done')
                                                        ✅
                                                    @elseif($project->status === 'Ongoing')
                                                        🚀
                                                    @elseif($project->status === 'Pending')
                                                        📅
                                                    @else
                                                        ⏸️
                                                    @endif
                                                    {{ $project->status }}
                                                </span>
                                            </td>
                                            <td class="p-2">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-calendar text-muted me-2"></i>
                                                    <span
                                                        class="fw-medium">{{ \Carbon\Carbon::parse($project->start_date)->format('d M, Y') }}</span>
                                                </div>
                                            </td>
                                            <td class="p-2">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-calendar-check text-muted me-2"></i>
                                                    <span
                                                        class="fw-medium">{{ \Carbon\Carbon::parse($project->due_date)->format('d M, Y') }}</span>
                                                </div>
                                            </td>
                                            <td class="p-2">
                                                @if ($project->status === 'Done')
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-calendar-times text-muted me-2"></i>
                                                        <span
                                                            class="fw-medium">{{ \Carbon\Carbon::parse($project->end_date)->format('d M, Y') }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-muted fst-italic">—</span>
                                                @endif
                                            </td>
                                            <td class="p-2">
                                                @if ($project->status === 'Done')
                                                    @php
                                                        $targetDate = \Carbon\Carbon::parse(
                                                            $project->due_date,
                                                        )->startOfDay();
                                                        $endDate = \Carbon\Carbon::parse(
                                                            $project->end_date,
                                                        )->startOfDay();
                                                        $delay = $endDate->greaterThan($targetDate)
                                                            ? $targetDate->diffInDays($endDate)
                                                            : 0;
                                                    @endphp

                                                    @if ($delay > 0)
                                                        <span class="badge bg-danger rounded-pill px-3 py-2">
                                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                                            {{ $delay }} Day{{ $delay > 1 ? 's' : '' }} Delay
                                                        </span>
                                                    @else
                                                        <span class="badge bg-success rounded-pill px-3 py-2">
                                                            <i class="fas fa-check me-1"></i>On Time
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="text-muted fst-italic">—</span>
                                                @endif
                                            </td>
                                            <td class="p-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="fw-medium">{{ $project->creator->name ?? 'N/A' }} -
                                                        {{ $project->creator->role->role_name ?? 'N/A' }}</span>
                                                </div>
                                            </td>
                                            <td class="p-2">
                                                <small
                                                    class="text-muted">{{ $project->created_at->format('d-m-y H:i') }}</small>
                                            </td>
                                            <td class="p-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="fw-medium">{{ $project->assignee->name ?? 'N/A' }} -
                                                        {{ $project->assignee->role->role_name ?? 'N/A' }}</span>
                                                </div>
                                            </td>
                                            <td class="px-3 py-3 no-export">
                                                <div class="dropdown">
                                                    <button
                                                        class="btn btn-outline-secondary btn-sm dropdown-toggle-no-caret"
                                                        type="button" id="actionMenu{{ $project->id }}"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3"
                                                        aria-labelledby="actionMenu{{ $project->id }}">
                                                        <!-- View Actions -->
                                                        <li>
                                                            <h6 class="dropdown-header text-primary fw-bold">
                                                                <i class="fas fa-eye me-2"></i>View Options
                                                            </h6>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('manager.tasks.discussion', encrypt($project->id)) }}">
                                                                <i class="fas fa-users me-2 text-info"></i>Task Discussion
                                                            </a>
                                                        </li>

                                                        @if ($project->status !== 'Done')
                                                            <li>
                                                                <hr class="dropdown-divider">
                                                            </li>

                                                            <!-- Project Actions -->
                                                            <li>
                                                                <h6 class="dropdown-header text-warning fw-bold">
                                                                    <i class="fas fa-cogs me-2"></i>Task Actions
                                                                </h6>
                                                            </li>

                                                            <!-- Hold/Resume Button -->
                                                            <li>
                                                                <button type="button" class="dropdown-item"
                                                                    onclick="openActionModal(
                                                                    '{{ $project->status === 'Hold' ? 'Resume' : 'Hold' }}',
                                                                    '{{ route('manager.task.toggleHold', $project->id) }}',
                                                                    'POST',
                                                                    '{{ $project->status === 'Hold' ? 'Do you want to resume this Task?' : 'Are you sure you want to hold this Task?' }}'
                                                                )">
                                                                    <i
                                                                        class="fas {{ $project->status === 'Hold' ? 'fa-play text-success' : 'fa-pause text-warning' }} me-2"></i>
                                                                    {{ $project->status === 'Hold' ? 'Resume Task' : 'Hold Task' }}

                                                                </button>
                                                            </li>

                                                            <!-- Mark as Complete Button -->
                                                            @if ($project->status === 'Ongoing')
                                                                <li>
                                                                    <button type="button" class="dropdown-item"
                                                                        onclick="openActionModal(
                                                                'Complete',
                                                                '{{ route('manager.task.complete', $project->id) }}',
                                                                'POST',
                                                                'Are you sure you want to mark this Task as completed? After this, no edits or operations will be allowed on the tasks.'
                                                            )">
                                                                        <i
                                                                            class="fas fa-check-circle me-2 text-success"></i>Mark
                                                                        as Completed
                                                                    </button>
                                                                </li>
                                                            @endif

                                                            <li>
                                                                <hr class="dropdown-divider">
                                                            </li>

                                                            <!-- Management Actions -->
                                                            <li>
                                                                <h6 class="dropdown-header text-secondary fw-bold">
                                                                    <i class="fas fa-tools me-2"></i>Management
                                                                </h6>
                                                            </li>

                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('manager.tasks.edit', encrypt($project->id)) }}">
                                                                    <i class="fas fa-edit me-2 text-primary"></i>Edit
                                                                    Project
                                                                </a>
                                                            </li>

                                                            <!-- Delete Button -->
                                                           @if ($project->created_by == auth()->id())
                                                                <li>
                                                                    <button type="button"
                                                                        class="dropdown-item text-danger"
                                                                        onclick="openActionModal(
                                                                    'Delete',
                                                                    '{{ route('manager.task.destroy', $project->id) }}',
                                                                    'DELETE',
                                                                    'Are you sure you want to permanently delete this Task? This action cannot be undone.'
                                                                )">
                                                                        <i class="fas fa-trash me-2"></i>Delete Task
                                                                    </button>
                                                                </li>
                                                            @endif
                                                        @else
                                                            <li>
                                                                <hr class="dropdown-divider">
                                                            </li>
                                                            <li>
                                                                <span class="dropdown-item-text text-muted">
                                                                    <i class="fas fa-lock me-2"></i>Task Completed - No
                                                                    actions available
                                                                </span>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Modal Template -->
    <div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="actionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-gradient-warning text-dark rounded-top-4 py-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-opacity-20 rounded-circle p-2 me-3">
                            <i class="fas fa-exclamation-triangle text-dark"></i>
                        </div>
                        <h5 class="modal-title fw-bold" id="actionModalLabel">Confirm Action</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-question-circle text-dark" style="font-size: 3rem;"></i>
                        </div>
                        <p class="fw-semibold text-dark fs-5" id="modalBodyContent">
                            <!-- Dynamic message -->
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <form method="POST" id="actionModalForm" class="w-100">
                        @csrf
                        <input type="hidden" name="_method" value="POST" id="modalMethod">
                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                                <i class="fas fa-times me-2"></i>Cancel
                            </button>
                            <button type="submit" class="btn btn-danger px-4">
                                <i class="fas fa-check me-2"></i>Yes, Confirm
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Enhanced Dropdown Menu Styles */
        .dropdown-toggle-no-caret::after {
            display: none;
        }

        .dropdown-menu {
            min-width: 220px;
            padding: 0.5rem 0;
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .dropdown-item {
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
            border-radius: 0;
        }

        .dropdown-item:hover {
            background-color: rgba(102, 126, 234, 0.1);
            color: #495057;
            transform: translateX(5px);
        }

        .dropdown-item.disabled {
            opacity: 0.6;
        }

        .dropdown-header {
            padding: 0.5rem 1rem 0.25rem;
            margin-bottom: 0;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .dropdown-divider {
            margin: 0.5rem 0;
            opacity: 0.2;
        }

        .dropdown-item-text {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .dropdown-item.text-danger:hover {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        /* Button styling for dropdown toggle */
        .btn.dropdown-toggle-no-caret {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .btn.dropdown-toggle-no-caret:hover {
            background-color: #667eea;
            color: white;
            transform: rotate(90deg);
        }

        /* Enhanced Custom Styles */
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-gradient-warning {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
            transform: scale(1.01);
            transition: all 0.2s ease;
        }

        .badge {
            font-size: 0.75em;
            letter-spacing: 0.5px;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "›";
            font-size: 1.2em;
        }

        .btn-group-vertical .btn-group {
            margin-bottom: 2px;
        }

        .btn-group-vertical .btn-group:last-child {
            margin-bottom: 0;
        }

        .filter-form .form-select:focus,
        .filter-form .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .modal-content {
            backdrop-filter: blur(10px);
        }

        @media (max-width: 768px) {
            .dropdown-menu {
                min-width: 200px;
            }

            .container-fluid {
                padding-left: 10px;
                padding-right: 10px;
            }

            .table-responsive {
                font-size: 0.85rem;
            }

            .d-flex.gap-2 {
                flex-direction: column;
            }
        }

        /* DataTable Export Buttons Styling */
        .dt-buttons {
            margin-bottom: 1rem;
        }

        .dt-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            border: none !important;
            color: white !important;
            padding: 0.5rem 1rem !important;
            margin-right: 0.5rem !important;
            border-radius: 0.5rem !important;
            font-weight: 500 !important;
            transition: all 0.3s ease !important;
        }

        .dt-button:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3) !important;
        }
    </style>

    <script>
        function openActionModal(actionType, formAction, method, message) {
            const modal = new bootstrap.Modal(document.getElementById('actionModal'));
            document.getElementById('actionModalLabel').textContent = actionType + ' Task';
            document.getElementById('modalBodyContent').textContent = message;
            document.getElementById('actionModalForm').action = formAction;
            document.getElementById('modalMethod').value = method;
            modal.show();
        }

        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>

    @push('scripts')
        <script>
            $(document).ready(function() {
                // Exclude the Action column (last column) from export
                var noExportClass = 'no-export';
                if (!$.fn.DataTable.isDataTable('#datatable')) {
                    $('#datatable').DataTable({
                        paging: false, // Laravel handles pagination
                        searching: true,
                        ordering: true,
                        info: false,
                        responsive: true,
                        dom: 'Bfrtip',
                        buttons: [{
                                extend: 'copyHtml5',
                                text: '<i class="fas fa-copy me-1"></i> Copy',
                                className: 'btn-primary',
                                exportOptions: {
                                    columns: ':not(.no-export)'
                                }
                            },
                            {
                                extend: 'excelHtml5',
                                text: '<i class="fas fa-file-excel me-1"></i> Excel',
                                className: 'btn-primary',
                                exportOptions: {
                                    columns: ':not(.no-export)'
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                text: '<i class="fas fa-file-csv me-1"></i> CSV',
                                className: 'btn-primary',
                                exportOptions: {
                                    columns: ':not(.no-export)'
                                }
                            },
                            {
                                extend: 'pdfHtml5',
                                text: '<i class="fas fa-file-pdf me-1"></i> PDF',
                                className: 'btn-primary',
                                exportOptions: {
                                    columns: ':not(.no-export)'
                                }
                            },
                            {
                                extend: 'print',
                                text: '<i class="fas fa-print me-1"></i> Print',
                                className: 'btn-primary',
                                exportOptions: {
                                    columns: ':not(.no-export)'
                                }
                            }
                        ],
                        language: {
                            search: '<i class="fas fa-search me-2"></i>',
                            searchPlaceholder: 'Search Tasks...',
                            lengthMenu: 'Show _MENU_ Tasks per page',
                            info: 'Showing _START_ to _END_ of _TOTAL_ Taks',
                            infoEmpty: 'No Tasks available',
                            infoFiltered: '(filtered from _MAX_ total Tasks)',
                            zeroRecords: 'No matching Tasks found',
                            emptyTable: 'No Tasks available in table'
                        },
                        columnDefs: [{
                            targets: 'no-export',
                            orderable: false
                        }],
                        order: [
                            [10, 'desc']
                        ], // Sort by Created At column descending
                        pageLength: 25,
                        lengthMenu: [
                            [10, 25, 50, 100, -1],
                            [10, 25, 50, 100, "All"]
                        ],
                        drawCallback: function() {
                            // Reinitialize tooltips after table redraw
                            $('[title]').tooltip();
                        }
                    });
                }

                // Custom search functionality
                $('#customSearch').on('keyup', function() {
                    $('#datatable').DataTable().search(this.value).draw();
                });

                // Add custom styling to DataTable elements
                $('.dataTables_wrapper .dataTables_filter input').addClass('form-control border-2');
                $('.dataTables_wrapper .dataTables_length select').addClass('form-select border-2');
            });
        </script>
    @endpush
@endsection
