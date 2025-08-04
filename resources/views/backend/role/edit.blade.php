@extends('backend.layout.master')
@section('title', 'Peran | Laravel Admin Dashboard')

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

                    <h6 class="card-title">Form Perbarui Peran</h6>

                    <form class="forms-sample">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Peran</label>
                            <input type="text" class="form-control" id="name" autocomplete="off"
                                placeholder="Admin">
                        </div>
                        <div class="mb-3">
                            <label for="guard_name" class="form-label">Guard Name</label>
                            <select class="form-select" id="guard_name">
                                <option selected disabled>Pilih Guard</option>
                                <option value="api">api</option>
                                <option value="web">web</option>
                            </select>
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
        const form = document.querySelector('.forms-sample');
        fetch('/api/roles/{{ $id }}', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.data) {
                    document.getElementById('name').value = data.data.name;
                    document.getElementById('guard_name').value = data.data.guard_name;
                }
            })
            .catch(error => {
                console.error('Error fetching role:', error);
            });
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const name = document.getElementById('name').value;
            const guardName = document.getElementById('guard_name');
            const guard = guardName.value;

            fetch('/api/roles/{{ $id }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                            ?.getAttribute('content'),
                        'Authorization': 'Bearer ' + token
                    },
                    body: JSON.stringify({
                        name: name,
                        guard_name: guard
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Peran berhasil diperbarui!',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            // Option 1: Redirect to roles index (as in your code)
                            window.location.href = "{{ route('roles.index') }}";
                            // Option 2: Refresh table (to align with delete)
                            // fetchDataAndUpdateTable();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: data.message || 'Gagal memperbarui peran.',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Gagal Memperbarui Peran.'
                    });
                    console.error('Error:', error);
                });
        });
    </script>
@endpush
