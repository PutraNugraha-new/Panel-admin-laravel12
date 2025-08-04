@extends('backend.layout.master')
@section('title', 'Jabatan | Laravel Admin Dashboard')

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
                    <a href="{{ route('departments.create') }}" class="btn btn-primary mb-3">
                        <i class="mdi mdi-plus"></i> Tambah Jabatan
                    </a>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Bidang</th>
                                    <th>Kode Bidang</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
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
                        title: 'Nama Bidang'
                    },
                    {
                        title: 'Kode Bidang'
                    },
                    {
                        title: 'Deskripsi'
                    },
                    {
                        title: 'Aksi',
                        orderable: false,
                        searchable: false
                    }
                ],
                language: {
                    emptyTable: "Tidak ada data yang tersedia di tabel"
                }
            });

            function fetchDataAndUpdateTable() {
                fetch('/api/departments', {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'Authorization': `Bearer ${token}`
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Gagal memuat data bidang: ' + response.statusText);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (!Array.isArray(data.data)) {
                            throw new Error('Expected an array in data but received: ' + typeof data.data);
                        }
                        if (data.data.length === 0) {
                            Swal.fire('Info', 'Tidak ada data bidang ditemukan.', 'info');
                            table.clear().draw();
                            return;
                        }

                        const formattedData = data.data.map((row, index) => [
                            index + 1,
                            row.name,
                            row.code,
                            row.description,
                            `
                            <a href="/departments/${row.id}" class="btn btn-primary btn-sm me-2">
                                <i class="mdi mdi-pencil"></i> Ubah
                            </a>
                            <button class="btn btn-danger btn-sm delete-department" data-id="${row.id}">
                                <i class="mdi mdi-delete"></i> Hapus
                            </button>
                        `
                        ]);

                        // Clear existing data and add new data
                        table.clear().rows.add(formattedData).draw();
                        attachDeleteListeners();
                    })
                    .catch(error => {
                        console.error('Error fetching data:', error);
                        Swal.fire('Error!', error.message, 'error');
                    });
            }

            function attachDeleteListeners() {
                // Remove existing listeners to prevent duplicates
                document.querySelectorAll('.delete-department').forEach(button => {
                    button.removeEventListener('click', handleDeleteClick);
                });

                // Add new listeners
                document.querySelectorAll('.delete-department').forEach(button => {
                    button.addEventListener('click', handleDeleteClick);
                });
            }

            function handleDeleteClick(event) {
                const departmentId = this.getAttribute('data-id');
                const apiUrl = `/api/departments/${departmentId}`;

                console.log('Department ID:', departmentId);
                console.log('API URL:', apiUrl);
                console.log('Token:', token);

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data Bidang ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#2563eb',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal',
                    customClass: {
                        confirmButton: 'custom-confirm-btn',
                        cancelButton: 'custom-cancel-btn'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(apiUrl, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Authorization': `Bearer ${token}`
                                }
                            })
                            .then(response => response.json().then(data => ({
                                status: response.status,
                                body: data
                            })))
                            .then(({
                                status,
                                body
                            }) => {
                                if (status === 200 && body.message === 'Bidang berhasil dihapus') {
                                    Swal.fire('Berhasil!', 'Bidang telah dihapus.', 'success')
                                        .then(() => {
                                            fetchDataAndUpdateTable();
                                        });
                                } else {
                                    throw new Error(body.message || 'Gagal menghapus bidang');
                                }
                            })
                            .catch(error => {
                                console.error('Error deleting user:', error);
                                Swal.fire('Gagal!', 'Gagal menghapus bidang: ' + error.message,
                                    'error');
                            });
                    }
                });
            }

            // Initial data fetch
            fetchDataAndUpdateTable();
        });
    </script>
@endpush
