@extends('backend.layout.master')
@section('title', 'Bidang | Laravel Admin Dashboard')

@push('plugin-styles')
    <!-- Plugin css import here -->
@endpush

@section('content')
    <nav class="page-breadcrumb">
        {{ Breadcrumbs::render() }}
    </nav>
    <!-- Page content here -->
    <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h6 class="card-title">Form Tambah Bidang</h6>

                    <form class="forms-sample">
                        <div class="mb-3">
                            <label for="exampleInputname" class="form-label">Nama Bidang</label>
                            <input type="text" name="name" class="form-control" id="exampleInputname"
                                autocomplete="off" placeholder="Nama Bidang" required>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputCode" class="form-label">Kode Bidang</label>
                            <input type="text" name="code" class="form-control" id="exampleInputCode"
                                placeholder="Kode Bidang" required>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputDeskripsi" class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" id="exampleInputDeskripsi" autocomplete="off" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary me-2">Submit</button>
                        <button class="btn btn-secondary">Cancel</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
@push('custom-scripts')
    <script>
        console.log(token);
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('.forms-sample');
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const name = document.getElementById('exampleInputname').value;
                const code = document.getElementById('exampleInputCode').value;
                const description = document.getElementById('exampleInputDeskripsi').value;
                const is_active = true;

                fetch('/api/departments', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                ?.getAttribute('content'),
                            'Authorization': 'Bearer ' + token
                        },
                        body: JSON.stringify({
                            name: name,
                            code: code,
                            description: description,
                            is_active: is_active
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.message && data.department) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Bidang Berhasil dibuat!',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = "{{ route('departments.index') }}";
                            });
                        } else {
                            // Ambil pesan error dari response
                            let errorMessage = data.message || 'Gagal Membuat bidang.';
                            if (data.errors) {
                                // Gabungkan semua pesan error menjadi satu string
                                errorMessage += '<br><ul>';
                                for (let field in data.errors) {
                                    errorMessage += `<li>${data.errors[field].join(', ')}</li>`;
                                }
                                errorMessage += '</ul>';
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                html: errorMessage // Gunakan html untuk mendukung format seperti list
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Gagal Membuat bidang.'
                        });
                        console.error('Error:', error);
                    });
            });
        });
    </script>
@endpush

@push('custom-scripts')
    <!-- Custom js here -->
@endpush
