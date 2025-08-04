@extends('backend.layout.master')
@section('title', 'Logs | Laravel Admin Dashboard')

@push('plugin-styles')
    <link href="{{ asset('build/plugins/datatables.net-bs5/dataTables.bootstrap5.min.css') }}" rel="stylesheet" />
@endpush

@section('content')
    <nav class="page-breadcrumb">
        {{ Breadcrumbs::render() }}
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pengguna</th>
                                    <th>Aktifitas</th>
                                    <th>Tipe Model</th>
                                    <th>Details</th>
                                    <th>Ip Address</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('plugin-scripts')
    <script src="{{ asset('build/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('build/plugins/datatables.net/dataTables.min.js') }}"></script>
    <script src="{{ asset('build/plugins/datatables.net-bs5/dataTables.bootstrap5.min.js') }}"></script>
@endpush

@push('custom-scripts')
    @vite(['resources/js/pages/data-table.js'])
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let table;

            // Check if DataTable is already initialized and destroy it if it exists
            if ($.fn.DataTable.isDataTable('#dataTableExample')) {
                $('#dataTableExample').DataTable().destroy();
            }

            // Initialize DataTables
            table = $('#dataTableExample').DataTable({
                columns: [{
                        title: 'No'
                    },
                    {
                        title: 'Pengguna'
                    },
                    {
                        title: 'Aktifitas'
                    },
                    {
                        title: 'Tipe Model'
                    },
                    {
                        title: 'Details'
                    },
                    {
                        title: 'Ip Address'
                    }
                ],
                language: {
                    emptyTable: "Tidak ada data yang tersedia di tabel"
                }
            });

            function fetchDataAndUpdateTable() {
                fetch('/api/logs', {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'Authorization': `Bearer ${token}`
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Gagal memuat data pengguna: ' + response.statusText);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (!Array.isArray(data.data)) {
                            throw new Error('Expected an array in data but received: ' + typeof data.data);
                        }
                        if (data.data.length === 0) {
                            Swal.fire('Info', 'Tidak ada data log ditemukan.', 'info');
                            table.clear().draw();
                            return;
                        }

                        const formattedData = data.data.map((row, index) => [
                            index + 1,
                            row.user ? row.user.name : '',
                            row.action,
                            row.model_type,
                            row.details,
                            row.ip_address
                        ]);

                        // Clear existing data and add new data
                        table.clear().rows.add(formattedData).draw();
                    })
                    .catch(error => {
                        console.error('Error fetching data:', error);
                        Swal.fire('Error!', error.message, 'error');
                    });
            }

            // Initial data fetch
            fetchDataAndUpdateTable();
        });
    </script>
@endpush
