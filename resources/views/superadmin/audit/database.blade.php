@extends('superadmin.layout.app')

@section('title', 'Apex Task - Database Audit Log')

@section('content')
    <div class="container-fluid py-4">
        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="fw-bold text-gradient-primary mb-0">
                <i class="fas fa-database me-2"></i> Database Audit Logs
            </h2>
        </div>

        {{-- Filters Section --}}
        <form method="GET" action="{{ route('superadmin.database.logs') }}">
            <div class="card shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3 text-dark">
                        <i class="fas fa-filter me-2 text-primary"></i> Filter Database Logs
                    </h5>
                    <div class="row g-3 align-items-end">

                        <div class="col-md-4 col-lg-3">
                            <label for="roleFilter" class="form-label text-muted mb-1">Filter by Role</label>
                            <select id="roleFilter" name="role"
                                class="form-select form-select-lg rounded-pill shadow-sm-hover">
                                <option value="">All Roles</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->role_name }}"
                                        {{ request('role') == $role->role_name ? 'selected' : '' }}>
                                        {{ $role->role_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 col-lg-3">
                            <label for="eventFilter" class="form-label text-muted mb-1">Filter by Event</label>
                            <select id="eventFilter" name="event"
                                class="form-select form-select-lg rounded-pill shadow-sm-hover">
                                <option value="">All Events</option>
                                @foreach ($events as $event)
                                    <option value="{{ $event }}" {{ request('event') == $event ? 'selected' : '' }}>
                                        {{ ucfirst($event) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 col-lg-2">
                            <label for="min-date" class="form-label text-muted mb-1">From Date</label>
                            <input type="date" id="min-date" name="from_date" value="{{ request('from_date') }}"
                                class="form-control form-control-lg rounded-pill shadow-sm-hover">
                        </div>

                        <div class="col-md-3 col-lg-2">
                            <label for="max-date" class="form-label text-muted mb-1">To Date</label>
                            <input type="date" id="max-date" name="to_date" value="{{ request('to_date') }}"
                                class="form-control form-control-lg rounded-pill shadow-sm-hover">
                        </div>

                        <div class="col-md-auto col-lg-2">
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm-hover">
                                <i class="fas fa-filter me-2"></i> Apply
                            </button>
                        </div>

                        <div class="col-md-auto col-lg-2">
                            <a href="{{ route('superadmin.database.logs') }}"
                                class="btn btn-outline-secondary btn-lg w-100 rounded-pill shadow-sm-hover">
                                <i class="fas fa-sync-alt me-2"></i> Reset
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>


        {{-- Database Log Table Card --}}
        <div class="card shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-white pt-4 pb-0 border-bottom-0">
                <h4 class="card-title fw-bold mb-0 text-dark">
                    <i class="fas fa-clipboard-list me-2 text-primary"></i> Log Entries
                </h4>
                <p class="card-text text-muted mt-1">Detailed records of database changes and activities.</p>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table id="databaselogTable" class="table table-borderless table-hover align-middle w-100">
                        <thead class="bg-primary-subtle text-muted text-uppercase fw-bold">
                            <tr>
                                <th scope="col" class="py-3 px-4 rounded-start-4">#</th>
                                <th scope="col" class="py-3 px-4">User</th>
                                <th scope="col" class="py-3 px-4">Role</th>
                                <th scope="col" class="py-3 px-4">Event</th>
                                <th scope="col" class="py-3 px-4">Model</th>
                                <th scope="col" class="py-3 px-4">Model ID</th>
                                <th scope="col" class="py-3 px-4">IP</th>
                                <th scope="col" class="py-3 px-4">Time</th>
                                <th scope="col" class="py-3 px-4 text-center rounded-end-4">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logs as $index => $log)
                                <tr class="border-bottom">
                                    <td class="px-4 py-3">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 fw-semibold">{{ $log->user->name ?? 'System' }} <br><span
                                            class="text-muted small">ID: {{ $log->user->id ?? '0' }}</span></td>
                                    <td class="px-4 py-3">{{ $log->user->role->role_name ?? 'N/A' }}</td>
                                    <td class="px-4 py-3">
                                        @php
                                            $event = strtolower($log->event);
                                            $badgeClass = match ($event) {
                                                'create' => 'bg-success',
                                                'update' => 'bg-primary',
                                                'delete' => 'bg-danger',
                                                default => 'bg-dark',
                                            };
                                        @endphp
                                        <span
                                            class="badge {{ $badgeClass }} py-2 px-3 rounded-pill text-uppercase font-monospace">
                                            {{ ucfirst($event) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-muted small">
                                        {{ $log->model ? class_basename($log->model) : 'N/A' }}</td>
                                    <td class="px-4 py-3">{{ $log->model_id ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 font-monospace">{{ $log->ip_address ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-nowrap">{{ $log->created_at->format('d M Y, h:i A') }}</td>
                                    <td class="text-center px-4 py-3">
                                        <button class="btn btn-sm btn-outline-info rounded-pill px-3" data-bs-toggle="modal"
                                            data-bs-target="#logModal{{ $log->id }}" title="View Details">
                                            <i class="fas fa-eye me-1"></i> <span class="d-none d-md-inline">View</span>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4 text-muted">
                                        <i class="fas fa-info-circle me-2"></i> No database logs found matching your
                                        criteria.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modals for each log entry --}}
    @foreach ($logs as $log)
        <div class="modal fade" id="logModal{{ $log->id }}" tabindex="-1"
            aria-labelledby="logModalLabel{{ $log->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content rounded-4 shadow-lg">
                    <div class="modal-header bg-gradient-primary text-white border-0 rounded-top-4">
                        <h5 class="modal-title fw-bold" id="logModalLabel{{ $log->id }}">
                            <i class="fas fa-file-alt me-2"></i> Database Log Details - {{ class_basename($log->model) }}
                            (ID: {{ $log->model_id ?? 'N/A' }})
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item d-flex justify-content-between align-items-center ps-0 pe-0">
                                <span class="fw-semibold">User:</span>
                                <span>{{ $log->user->name ?? 'System' }} (ID: {{ $log->user->id ?? '0' }})</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center ps-0 pe-0">
                                <span class="fw-semibold">Role:</span>
                                <span>{{ $log->user->role->role_name ?? 'N/A' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center ps-0 pe-0">
                                <span class="fw-semibold">Event Type:</span>
                                <span>
                                    @php
                                        $event = strtolower($log->event);
                                        $badgeClass = match ($event) {
                                            'create' => 'bg-success',
                                            'update' => 'bg-primary',
                                            'delete' => 'bg-danger',
                                            default => 'bg-dark',
                                        };
                                    @endphp
                                    <span
                                        class="badge {{ $badgeClass }} py-2 px-3 rounded-pill text-uppercase font-monospace">
                                        {{ ucfirst($event) }}
                                    </span>
                                </span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center ps-0 pe-0">
                                <span class="fw-semibold">Target Model:</span>
                                <span>{{ $log->model ? class_basename($log->model) : 'N/A' }} (ID:
                                    {{ $log->model_id ?? 'N/A' }})</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center ps-0 pe-0">
                                <span class="fw-semibold">IP Address:</span>
                                <span>{{ $log->ip_address ?? 'N/A' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center ps-0 pe-0">
                                <span class="fw-semibold">Timestamp:</span>
                                <span>{{ $log->created_at->format('d M Y, h:i:s A') }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center ps-0 pe-0">
                                <span class="fw-semibold">URL:</span>
                                <span class="text-break">{{ $log->url ?? 'N/A' }}</span>
                            </li>
                        </ul>

                        <h6 class="fw-bold mb-2">Old Values:</h6>
                        <pre class="bg-light p-3 rounded-3 border overflow-auto small text-dark">{{ json_encode($log->old_values, JSON_PRETTY_PRINT) }}</pre>

                        <h6 class="fw-bold mt-4 mb-2">New Values:</h6>
                        <pre class="bg-light p-3 rounded-3 border overflow-auto small text-dark">{{ json_encode($log->new_values, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">
                            <i class="fas fa-times-circle me-2"></i> Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @push('scripts')
        {{-- Required for Moment.js for date filtering --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>

        {{-- DataTables CSS/JS (ensure these are available) --}}
        <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap5.min.css">

        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap5.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>

        <style>
            /* Global Styles for consistency */
            body {
                background-color: #f8f9fa;
                /* Light background for the page */
            }

            .text-gradient-primary {
                background: linear-gradient(45deg, #667eea, #764ba2);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .bg-gradient-primary {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }

            .btn-primary {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border: none;
                transition: all 0.3s ease;
                box-shadow: 0 4px 10px rgba(102, 126, 234, 0.2);
            }

            .btn-primary:hover {
                background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
                transform: translateY(-2px);
                box-shadow: 0 8px 15px rgba(102, 126, 234, 0.3);
            }

            .btn-outline-secondary {
                color: #6c757d;
                border-color: #6c757d;
                transition: all 0.3s ease;
            }

            .btn-outline-secondary:hover {
                background-color: #6c757d;
                color: #fff;
            }

            .btn-secondary {
                /* For modal close button */
                background-color: #6c757d;
                border-color: #6c757d;
                color: #fff;
                transition: all 0.3s ease;
            }

            .btn-secondary:hover {
                background-color: #5a6268;
                border-color: #545b62;
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }

            .btn-outline-info,
            .btn-outline-success,
            .btn-outline-danger,
            .btn-outline-dark,
            .btn-outline-warning {
                transition: all 0.2s ease;
            }

            .btn-outline-info:hover {
                background-color: #17a2b8;
                color: #fff;
            }

            .btn-outline-success:hover {
                background-color: #28a745;
                color: #fff;
            }

            .btn-outline-danger:hover {
                background-color: #dc3545;
                color: #fff;
            }

            .btn-outline-dark:hover {
                background-color: #212529;
                color: #fff;
            }

            .btn-outline-warning:hover {
                background-color: #ffc107;
                color: #212529;
            }


            .shadow-sm-hover:hover {
                box-shadow: 0 .25rem .5rem rgba(0, 0, 0, .15) !important;
            }

            .card {
                border: none;
                transition: all 0.3s ease;
            }

            .card-header {
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            }

            .form-select.rounded-pill {
                border-radius: 50rem !important;
                padding-left: 1.25rem;
                padding-right: 1.25rem;
            }

            .form-control.rounded-pill {
                border-radius: 50rem !important;
                padding-left: 1.25rem;
                padding-right: 1.25rem;
            }

            /* --- Table Specific Styles --- */
            .table-responsive {
                border-radius: 0.75rem;
                /* Match card border-radius */
                overflow: hidden;
                /* Ensures rounded corners are visible */
            }

            .table {
                margin-bottom: 0;
                /* Remove default table bottom margin */
                border-collapse: separate;
                /* Required for border-radius on cells */
                border-spacing: 0;
                /* Required for border-radius on cells */
            }

            .table thead {
                background-color: #e0f2f7;
                /* Lighter shade of primary for header */
                color: #4a5568;
                /* Darker text for header */
                font-size: 0.85rem;
            }

            .table thead th {
                border: none !important;
                /* Remove individual cell borders in header */
                padding-top: 1rem;
                padding-bottom: 1rem;
                vertical-align: middle;
            }

            .table thead th.rounded-start-4 {
                border-top-left-radius: 0.75rem;
                border-bottom-left-radius: 0.75rem;
            }

            .table thead th.rounded-end-4 {
                border-top-right-radius: 0.75rem;
                border-bottom-right-radius: 0.75rem;
            }

            .table tbody tr {
                transition: background-color 0.2s ease, transform 0.2s ease;
                background-color: #fff;
                /* Ensure white background for rows */
                border-bottom: 1px solid #edf2f7;
                /* Subtle separator line */
            }

            .table tbody tr:last-child {
                border-bottom: none;
                /* No border for the last row */
            }

            .table tbody tr:hover {
                background-color: #f6f8fa;
                /* Light hover effect */
                transform: translateY(-2px);
                /* Slight lift on hover */
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
                /* Subtle shadow on hover */
                z-index: 1;
                /* Ensure shadow is on top */
            }

            .table tbody td {
                padding: 0.9rem 1rem;
                /* Adjusted padding for cells */
                border: none !important;
                /* Remove individual cell borders in body */
                font-size: 0.9rem;
            }

            .table.dataTable tbody td {
                /* Ensure DataTables cells align correctly */
                padding: 0.9rem 1rem !important;
            }

            .badge {
                font-weight: 600;
                /* Make badge text a bit bolder */
                letter-spacing: 0.5px;
                /* Slight letter spacing for readability */
            }

            /* DataTable specific overrides */
            div.dataTables_wrapper div.dataTables_length label,
            div.dataTables_wrapper div.dataTables_filter label {
                font-weight: 500;
                color: #4a5568;
            }

            div.dataTables_wrapper div.dataTables_filter input {
                border-radius: 0.5rem;
                border: 1px solid #e2e8f0;
                padding: 0.5rem 1rem;
                width: 250px;
                /* Adjust search input width */
                transition: all 0.2s ease;
            }

            div.dataTables_wrapper div.dataTables_filter input:focus {
                border-color: #667eea;
                box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
            }

            div.dataTables_wrapper div.dataTables_info {
                font-size: 0.85rem;
                color: #718096;
            }

            /* --- Pagination Fix --- */
            div.dataTables_wrapper div.dataTables_paginate .pagination {
                justify-content: flex-end;
                /* Align pagination to right */
            }

            div.dataTables_wrapper div.dataTables_paginate .pagination .page-item .page-link {
                border-radius: 0.5rem;
                /* Match general button radius */
                margin: 0 0.2rem;
                transition: all 0.2s ease;
                background-color: #fff;
                /* Ensure white background for default state */
                border: 1px solid #dee2e6;
                /* Bootstrap default border */
                color: #0d6efd;
                /* Bootstrap blue text */
                padding: 0.5rem 0.75rem;
                /* Standard Bootstrap padding */
            }

            div.dataTables_wrapper div.dataTables_paginate .pagination .page-item .page-link:hover {
                /* Override any conflicting default/browser styles */
                background-color: #e9ecef !important;
                /* Light grey hover */
                border-color: #dee2e6 !important;
                color: #0a58ca !important;
                /* Darker blue text on hover */
                outline: none !important;
                /* Remove outline */
                box-shadow: none !important;
                /* Remove any box shadow */
            }

            div.dataTables_wrapper div.dataTables_paginate .pagination .page-item.active .page-link {
                background-color: #667eea !important;
                /* Active background */
                border-color: #667eea !important;
                /* Active border */
                color: white !important;
                /* Active text color */
                box-shadow: 0 2px 5px rgba(102, 126, 234, 0.25) !important;
                /* Subtle shadow for active */
            }

            div.dataTables_wrapper div.dataTables_paginate .pagination .page-item.active .page-link:hover {
                /* Ensure active hover is still on brand */
                background-color: #5a6fd8 !important;
                border-color: #5a6fd8 !important;
                transform: none !important;
                /* No lift on active hover */
                box-shadow: 0 2px 7px rgba(102, 126, 234, 0.35) !important;
            }

            /* For disabled pagination buttons */
            div.dataTables_wrapper div.dataTables_paginate .pagination .page-item.disabled .page-link {
                background-color: #e9ecef !important;
                border-color: #dee2e6 !important;
                color: #6c757d !important;
                cursor: not-allowed;
            }


            .dataTables_wrapper .dt-buttons .btn {
                margin-top: 1rem;
                /* Space between table and buttons */
            }

            /* Modal specific styles */
            .modal-content.rounded-4 {
                border-radius: 1.5rem !important;
            }

            .modal-header.bg-gradient-primary {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }

            .modal-footer {
                border-top: none;
            }

            /* Pre-formatted JSON content */
            pre {
                white-space: pre-wrap;
                /* Wrap long lines */
                word-break: break-all;
                /* Break words to fit */
                font-family: 'Roboto Mono', monospace;
                /* A common monospace font */
            }

            /* Responsive adjustments for action buttons */
            @media (max-width: 767.98px) {
                .d-flex.justify-content-center.flex-wrap.gap-2 {
                    flex-direction: column;
                    align-items: center;
                }

                .d-flex.justify-content-center.flex-wrap.gap-2 .btn {
                    width: 100%;
                }

                div.dataTables_wrapper div.dataTables_filter input {
                    width: 100%;
                    /* Full width search on small screens */
                }

                div.dataTables_wrapper div.dataTables_paginate .pagination {
                    justify-content: center;
                    /* Center pagination on small screens */
                }
            }
        </style>
        <script>
            $(document).ready(function() {
                const table = $('#databaselogTable').DataTable({
                    dom: "<'row mb-3'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>" +
                        // 'i' for info, 'p' for pagination
                        "<'row mt-3'<'col-sm-12'B>>", // Buttons at the bottom
                    responsive: true,
                    pagingType: 'full_numbers', // This ensures full pagination controls (First, Previous, Next, Last, and numbers)
                    processing: true,
                    serverSide: false, // As per your original code
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Search logs...",
                        lengthMenu: "_MENU_ entries per page",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries", // Info text
                        paginate: {
                            first: '<i class="fas fa-angle-double-left"></i>',
                            last: '<i class="fas fa-angle-double-right"></i>',
                            next: '<i class="fas fa-angle-right"></i>',
                            previous: '<i class="fas fa-angle-left"></i>'
                        }
                    },
                    buttons: [{
                            extend: 'csv',
                            exportOptions: {
                                columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                            }, // Exclude 'Details' column (index 9)
                            className: 'btn btn-sm btn-outline-info rounded-pill',
                            text: '<i class="fas fa-file-csv me-1"></i> CSV'
                        },
                        {
                            extend: 'excel',
                            exportOptions: {
                                columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                            }, // Exclude 'Details' column
                            className: 'btn btn-sm btn-outline-success rounded-pill',
                            text: '<i class="fas fa-file-excel me-1"></i> Excel'
                        },
                        {
                            extend: 'pdf',
                            exportOptions: {
                                columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                            }, // Exclude 'Details' column
                            className: 'btn btn-sm btn-outline-danger rounded-pill',
                            text: '<i class="fas fa-file-pdf me-1"></i> PDF',
                            title: 'Database Audit Logs Report - EDUPHIN',
                            messageTop: 'Generated on: {{ date('Y-m-d H:i:s') }}',
                            customize: function(doc) {
                                doc.content[1].table.widths = Array(doc.content[1].table.body[0]
                                    .length + 1).join('*').split('');
                                doc.styles.tableHeader.fillColor =
                                '#e0f2f7'; /* Lighter header background for PDF */
                                doc.styles.tableHeader.color = '#4a5568';
                                doc.styles.tableHeader.bold = true;
                            }
                        },
                        {
                            extend: 'print',
                            exportOptions: {
                                columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                            }, // Exclude 'Details' column
                            className: 'btn btn-sm btn-outline-dark rounded-pill',
                            text: '<i class="fas fa-print me-1"></i> Print',
                            title: 'Database Audit Logs Report - EDUPHIN',
                            messageTop: '<p>Filtered Database Audit Logs data - Eduphin</p><p>Generated on: {{ date('Y-m-d H:i:s') }}</p>',
                            customize: function(win) {
                                $(win.document.body).find('table')
                                    .addClass(
                                    'table-bordered') // Add Bootstrap table-bordered for print
                                    .css('font-size', '10pt');
                                $(win.document.body).find('thead')
                                    .css({
                                        'background-color': '#e0f2f7',
                                        'color': '#4a5568'
                                    });
                            }
                        }
                    ],
                    columnDefs: [{
                            "orderable": false,
                            "searchable": false,
                            "targets": [7]
                        } // Target the 'Details' column at index 9
                    ]
                });

                // Filter by institute
                $('#instituteFilter').on('change', function() {
                    table.column(2).search(this.value).draw(); // Institute is at column index 2
                });

                // Filter by role
                $('#roleFilter').on('change', function() {
                    table.column(3).search(this.value).draw(); // Role is at column index 3
                });

                // Filter by event
                $('#eventFilter').on('change', function() {
                    let value = $(this).val();
                    table.column(4).search(value).draw(); // Event is at column index 4
                });

                // Date Range Filter using From and To inputs
                $('#min-date, #max-date').on('change', function() {
                    table.draw();
                });

                // Reset Filters button click
                $('#reset-filters').on('click', function() {
                    // Clear filter input values
                    $('#instituteFilter').val('');
                    $('#roleFilter').val('');
                    $('#eventFilter').val('');
                    $('#min-date').val('');
                    $('#max-date').val('');

                    // Clear column-specific searches
                    table.column(2).search(''); // Clear institute filter
                    table.column(3).search(''); // Clear role filter
                    table.column(4).search(''); // Clear event filter

                    // Redraw the table with cleared filters
                    table.draw();
                });

                // Custom date filter
                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    const minDateStr = $('#min-date').val();
                    const maxDateStr = $('#max-date').val();
                    const dateStr = data[8]; // column index for Time
                    const logDate = moment(dateStr, 'DD MMM YYYY, hh:mm A'); // Parse the displayed format

                    // If date string is invalid, and no date filter is set, allow it. Otherwise, filter it out.
                    if (!logDate.isValid()) {
                        return (!minDateStr && !maxDateStr);
                    }

                    const minDate = minDateStr ? moment(minDateStr, 'YYYY-MM-DD').startOf('day') : null;
                    const maxDate = maxDateStr ? moment(maxDateStr, 'YYYY-MM-DD').endOf('day') : null;

                    if (minDate && logDate.isBefore(minDate)) return false;
                    if (maxDate && logDate.isAfter(maxDate)) return false;

                    return true;
                });
            });
        </script>
    @endpush
@endsection
