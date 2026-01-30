@extends('superadmin.layout.app')

@section('title', 'Apex Task- Assign Users to Project')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- Header Section -->
            <div class="mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary rounded-circle p-3 me-3">
                            <i class="fas fa-user-cog text-white"></i>
                        </div>
                        <div>
                            <h2 class="mb-1 text-dark fw-bold">Assign Users to Project</h2>
                            <p class="text-muted mb-0">
                                Project: <span class="fw-semibold text-primary">{{ $project->title }}</span> 
                                <span class="badge bg-light text-dark ms-2">ID #{{ $project->id }}</span>
                            </p>
                        </div>
                    </div>
                    <div>
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Projects
                        </a>
                    </div>
                </div>
                
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-light rounded px-3 py-2">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Projects</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Assign Users</li>
                    </ol>
                </nav>
            </div>

            <!-- Alert Messages -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4 mb-4" role="alert">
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
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-4 mb-4" role="alert">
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

            <!-- Project Status Info -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 bg-light">
                        <div class="card-body py-3">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-flag text-primary me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Status</small>
                                            <span class="badge rounded-pill px-3 py-2 fw-semibold
                                                @if ($project->status === 'Completed') bg-success text-white
                                                @elseif($project->status === 'Active') bg-primary text-white
                                                @elseif($project->status === 'Upcoming') bg-info text-white
                                                @else bg-secondary text-white @endif">
                                                {{ $project->status }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-users text-success me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Assigned Users</small>
                                            <span class="fw-bold text-dark">{{ count($assignedUsers) }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-calendar text-warning me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Target Date</small>
                                            <span class="fw-medium text-dark">{{ \Carbon\Carbon::parse($project->Target_date)->format('d M, Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-flag text-danger me-2"></i>
                                        <div>
                                            <small class="text-muted d-block">Priority</small>
                                            <span class="badge rounded-pill px-2 py-1
                                                @if ($project->priority === 'High') bg-danger text-white
                                                @elseif($project->priority === 'Medium') bg-warning text-dark
                                                @else bg-success text-white @endif">
                                                {{ $project->priority }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (in_array($project->status, ['Active', 'Upcoming']))
                <!-- Assign Users Form -->
                <div class="card shadow-lg border-0 rounded-4 mb-4">
                    <div class="card-header bg-gradient-primary text-white rounded-top-4 py-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-user-plus me-2"></i>
                            <h5 class="mb-0">Assign New Users</h5>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('superadmin.projects.assignUsers', $project->id) }}">
                            @csrf
                            <div class="accordion accordion-flush" id="userRoleAccordion">
                                @forelse ($groupedUsers as $role => $group)
                                    <div class="accordion-item border rounded-3 mb-3 shadow-sm">
                                        <h2 class="accordion-header" id="heading{{ $loop->index }}">
                                            <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }} fw-semibold" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse{{ $loop->index }}"
                                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                                aria-controls="collapse{{ $loop->index }}">
                                                <i class="fas fa-user-tag me-2 text-primary"></i>
                                                {{ ucfirst($role) }} 
                                                <span class="badge bg-primary ms-2">{{ $group->count() }} Users</span>
                                            </button>
                                        </h2>
                                        <div id="collapse{{ $loop->index }}"
                                            class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                            aria-labelledby="heading{{ $loop->index }}" data-bs-parent="#userRoleAccordion">
                                            <div class="accordion-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table table-hover align-middle mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th class="px-3 py-3">
                                                                    <div class="form-check">
                                                                        <input type="checkbox" class="form-check-input select-all-role" data-role="{{ $role }}">
                                                                        <label class="form-check-label fw-semibold">Select All</label>
                                                                    </div>
                                                                </th>
                                                                <th class="px-3 py-3">
                                                                    <i class="fas fa-user me-1"></i>Name
                                                                </th>
                                                                <th class="px-3 py-3">
                                                                    <i class="fas fa-envelope me-1"></i>Email
                                                                </th>
                                                                <th class="px-3 py-3">
                                                                    <i class="fas fa-briefcase me-1"></i>Role in Project
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($group as $user)
                                                                <tr class="border-bottom">
                                                                    <td class="px-3 py-3">
                                                                        <div class="form-check">
                                                                            <input type="checkbox" 
                                                                                   class="form-check-input user-checkbox" 
                                                                                   name="user_ids[]"
                                                                                   value="{{ $user->id }}" 
                                                                                   id="user{{ $user->id }}"
                                                                                   data-role="{{ $role }}">
                                                                        </div>
                                                                    </td>
                                                                    <td class="px-3 py-3">
                                                                        <div class="d-flex align-items-center">
                                                                            <div class="bg-primary rounded-circle p-2 me-3" style="width: 40px; height: 40px;">
                                                                                <i class="fas fa-user text-white" style="font-size: 14px;"></i>
                                                                            </div>
                                                                            <div>
                                                                                <label for="user{{ $user->id }}" class="fw-semibold text-dark mb-0">
                                                                                    {{ $user->name }}
                                                                                </label>
                                                                                <small class="text-muted d-block">{{ ucfirst($role) }}</small>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td class="px-3 py-3">
                                                                        <span class="text-muted">{{ $user->email }}</span>
                                                                    </td>
                                                                    <td class="px-3 py-3">
                                                                        <input type="text" 
                                                                               name="roles[{{ $user->id }}]"
                                                                               class="form-control border-2"
                                                                               placeholder="e.g. Lead Developer, Code Reviewer...">
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="alert alert-info border-0 rounded-4">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-info-circle text-info me-2"></i>
                                            <span>No users available to assign to this project.</span>
                                        </div>
                                    </div>
                                @endforelse
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-success btn-lg px-4 shadow">
                                    <i class="fas fa-user-plus me-2"></i>Assign Selected Users
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <div class="alert alert-warning border-0 rounded-4 mb-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-lock text-warning me-2"></i>
                        <span>This project is {{ $project->status }}. User assignment is not available.</span>
                    </div>
                </div>
            @endif

            <!-- Currently Assigned Users -->
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-light border-0 rounded-top-4 py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-users text-primary me-2"></i>
                            <h5 class="mb-0 text-dark fw-semibold">Currently Assigned Users</h5>
                        </div>
                        <div class="badge bg-primary fs-6">{{ count($assignedUsers) }} Users</div>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if(count($assignedUsers) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="datatable">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="px-3 py-3">
                                            <i class="fas fa-user me-1"></i>Name
                                        </th>
                                        <th class="px-3 py-3">
                                            <i class="fas fa-envelope me-1"></i>Email
                                        </th>
                                        <th class="px-3 py-3">
                                            <i class="fas fa-briefcase me-1"></i>Role in Project
                                        </th>
                                        <th class="px-3 py-3">
                                            <i class="fas fa-calendar-plus me-1"></i>Assigned At
                                        </th>
                                        @if ($project->status !== 'Completed')
                                            <th class="px-3 py-3 no-export">
                                                <i class="fas fa-cogs me-1"></i>Actions
                                            </th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($assignedUsers as $user)
                                        <tr class="border-bottom">
                                            <td class="px-3 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-success rounded-circle p-2 me-3" style="width: 40px; height: 40px;">
                                                        <i class="fas fa-user text-white" style="font-size: 14px;"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold text-dark">{{ $user->name }}</div>
                                                        <small class="text-muted">Assigned User</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-3 py-3">
                                                <span class="text-muted">{{ $user->email }}</span>
                                            </td>
                                            <td class="px-3 py-3">
                                                <span class="badge bg-info text-white px-3 py-2 rounded-pill">
                                                    {{ $user->pivot->role ?: 'Team Member' }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-3">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-calendar text-muted me-2"></i>
                                                    <span class="fw-medium">{{ $user->pivot->created_at->format('d M Y H:i') }}</span>
                                                </div>
                                            </td>
                                            @if ($project->status !== 'Completed')
                                                <td class="px-3 py-3 no-export">
                                                    <button type="button" 
                                                            class="btn btn-outline-danger btn-sm"
                                                            onclick="showUnassignModal('{{ $user->name }}', '{{ $user->id }}', '{{ $project->id }}')">
                                                        <i class="fas fa-user-minus me-1"></i>Unassign
                                                    </button>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <i class="fas fa-users text-muted mb-3" style="font-size: 3rem;"></i>
                                <h5 class="text-muted">No Users Assigned</h5>
                                <p class="text-muted">Assign users to this project to get started</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Unassign Confirmation Modal -->
<div class="modal fade" id="unassignModal" tabindex="-1" aria-labelledby="unassignModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-gradient-danger text-white rounded-top-4 py-3">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-20 rounded-circle p-2 me-3">
                        <i class="fas fa-user-minus text-white"></i>
                    </div>
                    <h5 class="modal-title fw-bold" id="unassignModalLabel">Confirm User Unassignment</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="fas fa-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-3">Are you sure you want to unassign this user?</h6>
                    <p class="text-muted mb-0">
                        User <strong id="userName"></strong> will be removed from this project. 
                        This action cannot be undone.
                    </p>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <form method="POST" id="unassignForm">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex gap-2 justify-content-end">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-danger px-4">
                            <i class="fas fa-user-minus me-2"></i>Yes, Unassign
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
/* Enhanced Custom Styles */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.bg-gradient-danger {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
}

.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
}

.btn-success {
    background: linear-gradient(135deg, #51cf66 0%, #40c057 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(64, 192, 87, 0.3);
}

.table-hover tbody tr:hover {
    background-color: rgba(102, 126, 234, 0.05);
    transform: scale(1.01);
    transition: all 0.2s ease;
}

.accordion-button:not(.collapsed) {
    background-color: rgba(102, 126, 234, 0.1);
    color: #495057;
}

.accordion-button:focus {
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    border-color: #667eea;
}

.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    font-size: 1.2em;
}

.badge {
    font-size: 0.75em;
    letter-spacing: 0.5px;
}

@media (max-width: 768px) {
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
// Select All functionality
document.addEventListener('DOMContentLoaded', function() {
    // Handle Select All checkboxes
    document.querySelectorAll('.select-all-role').forEach(function(selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const role = this.dataset.role;
            const checkboxes = document.querySelectorAll(`input[data-role="${role}"].user-checkbox`);
            
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = selectAllCheckbox.checked;
            });
        });
    });

    // Handle individual checkboxes
    document.querySelectorAll('.user-checkbox').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const role = this.dataset.role;
            const allCheckboxes = document.querySelectorAll(`input[data-role="${role}"].user-checkbox`);
            const checkedCheckboxes = document.querySelectorAll(`input[data-role="${role}"].user-checkbox:checked`);
            const selectAllCheckbox = document.querySelector(`.select-all-role[data-role="${role}"]`);
            
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = allCheckboxes.length === checkedCheckboxes.length;
                selectAllCheckbox.indeterminate = checkedCheckboxes.length > 0 && checkedCheckboxes.length < allCheckboxes.length;
            }
        });
    });
});

// Unassign modal function
function showUnassignModal(userName, userId, projectId) {
    document.getElementById('userName').textContent = userName;
    document.getElementById('unassignForm').action = `/superladmin/projects/${projectId}/unassign-user/${userId}`;
    
    const modal = new bootstrap.Modal(document.getElementById('unassignModal'));
    modal.show();
}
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
                        searchPlaceholder: 'Search users...',
                        lengthMenu: 'Show _MENU_ users per page',
                        info: 'Showing _START_ to _END_ of _TOTAL_ users',
                        infoEmpty: 'No users available',
                        infoFiltered: '(filtered from _MAX_ total users)',
                        zeroRecords: 'No matching users found',
                        emptyTable: 'No users assigned to this project'
                    },
                    columnDefs: [
                        {
                            targets: 'no-export',
                            orderable: false
                        }
                    ],
                    order: [[3, 'desc']], // Sort by Assigned At column descending
                    pageLength: 25,
                    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                    drawCallback: function() {
                        // Reinitialize tooltips after table redraw
                        $('[title]').tooltip();
                    }
                });
            }
        });
    </script>
@endpush
@endsection