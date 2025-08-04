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

                    <h6 class="card-title">Form Ubah Bidang</h6>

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
            fetch(`/api/departments/{{ $id }}`)
                .then(response => response.json())
                .then(data => {
                    if (data.data) {
                        document.getElementById('exampleInputname').value = data.data.name || '';
                        document.getElementById('exampleInputCode').value = data.data.code || '';
                        document.getElementById('exampleInputDeskripsi').value = data.data.description || '';
                    }
                })
                .catch(error => {
                    console.error('Error fetching user data:', error);
                });

            const form = document.querySelector('.forms-sample');
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const name = document.getElementById('exampleInputname').value;
                const code = document.getElementById('exampleInputCode').value;
                const description = document.getElementById('exampleInputDeskripsi').value;

                fetch(`/api/departments/{{ $id }}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Authorization': `Bearer ${token}`,
                            'X-CSRF-TOKEN': csrf_token,
                        },
                        body: JSON.stringify({
                            name: name,
                            code: code,
                            description: description,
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
