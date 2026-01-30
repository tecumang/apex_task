@extends('superadmin.layout.app')

@section('title', 'Apex Task - Superadmin User Management')

@section('content')
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">User Management</h2>
            <a href="{{ route('admin.users.create') }}" class="btn btn-success">
                <i class="bi bi-plus-lg"></i> Add User
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">-- All Status --</option>
                            @foreach ($statusOptions as $status)
                                <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Role</label>
                        <select name="role_id" class="form-select">
                            <option value="">-- All Roles --</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ ucfirst($role->role_name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">Apply Filters</button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="datatable">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th class="no-export" style="width: 130px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ ucfirst($user->role->role_name ?? '-') }}</td>
                                    <td>
                                        @php
                                            $statusColor = match ($user->status) {
                                                'live' => 'bg-success',
                                                'suspend' => 'bg-secondary',
                                                'expired' => 'bg-danger',
                                                default => 'bg-light text-dark',
                                            };
                                        @endphp

                                        <span class="badge {{ $statusColor }}">
                                            {{ ucfirst($user->status) }}
                                        </span>


                                    </td>
                                    <td class="d-flex gap-2">
                                        <a href="{{ route('admin.users.edit', encrypt($user->id)) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="far fa-pen-to-square"></i> Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                                            style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('Delete this user?')">
                                                <i class="fas fa-dumpster"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{-- For blade based pagination, uncomment below --}}
                    {{ $users->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>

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
                                exportOptions: {
                                    columns: ':not(.no-export)'
                                }
                            },
                            {
                                extend: 'excelHtml5',
                                exportOptions: {
                                    columns: ':not(.no-export)'
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                exportOptions: {
                                    columns: ':not(.no-export)'
                                }
                            },
                            {
                                extend: 'pdfHtml5',
                                exportOptions: {
                                    columns: ':not(.no-export)'
                                }
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: ':not(.no-export)'
                                }
                            },
                        ]
                    });
                }
            });
        </script>
    @endpush

@endsection
