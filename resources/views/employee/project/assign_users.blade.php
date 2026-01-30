@extends('employee.layout.app')

@section('title', 'Apex Task - Assign Users to Project')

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
                            <a href="{{ route('employee.projects.index') }}" class="btn btn-outline-secondary">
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
                                                <span
                                                    class="badge rounded-pill px-3 py-2 fw-semibold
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
                                                <span
                                                    class="fw-medium text-dark">{{ \Carbon\Carbon::parse($project->Target_date)->format('d M, Y') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-flag text-danger me-2"></i>
                                            <div>
                                                <small class="text-muted d-block">Priority</small>
                                                <span
                                                    class="badge rounded-pill px-2 py-1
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
                        @if (count($assignedUsers) > 0)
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($assignedUsers as $user)
                                            <tr class="border-bottom">
                                                <td class="px-3 py-3">
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-success rounded-circle p-2 me-3"
                                                            style="width: 40px; height: 40px;">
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
                                                        <span
                                                            class="fw-medium">{{ $user->pivot->created_at->format('d M Y H:i') }}</span>
                                                    </div>
                                                </td>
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

        .breadcrumb-item+.breadcrumb-item::before {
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
                        columnDefs: [{
                            targets: 'no-export',
                            orderable: false
                        }],
                        order: [
                            [3, 'desc']
                        ], // Sort by Assigned At column descending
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
            });
        </script>
    @endpush
@endsection
