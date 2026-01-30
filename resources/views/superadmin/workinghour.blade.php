@extends('superadmin.layout.app')

@section('title', 'Working Hours')

@section('content')

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Working Hours</h2>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="datatable">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>First Login</th>
                                <th>Last Logout</th>
                                <th>Total Worked(Hr/Min)</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($records as $row)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($row->date)->format('d M Y') }}</td>
                                    <td>
                                        {{ $row->first_check_in ? \Carbon\Carbon::parse($row->first_check_in)->format('h:i A') : '-' }}
                                    </td>
                                    <td>
                                        {{ $row->last_check_out ? \Carbon\Carbon::parse($row->last_check_out)->format('h:i A') : '-' }}
                                    </td>
                                    <td>
                                        <strong>{{ gmdate('H:i', $row->total_minutes * 60) }}</strong>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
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
