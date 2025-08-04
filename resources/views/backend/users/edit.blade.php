@extends('backend.layout.master')
@section('title', 'Pengguna | Laravel Admin Dashboard')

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

                    <h6 class="card-title">Form Tambah Pengguna</h6>

                    <form class="forms-sample">
                        <div class="mb-3">
                            <label for="exampleInputUsername1" class="form-label">Nama Pengguna</label>
                            <input type="text" name="name" class="form-control" id="exampleInputUsername1"
                                autocomplete="off" placeholder="Username" required>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Alamat Email</label>
                            <input type="email" name="email" class="form-control" id="exampleInputEmail1"
                                placeholder="Email" required>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" id="exampleInputPassword1"
                                autocomplete="off" placeholder="Password">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlSelect1" class="form-label">Peran Pengguna</label>
                            <select class="form-select" name="role" id="exampleFormControlSelect1" required>
                                <option selected disabled>Pilih Peran</option>
                                <option>Superadmin</option>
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
        console.log(token);
        document.addEventListener('DOMContentLoaded', function() {
            fetch('/api/roles')
                .then(response => response.json())
                .then(data => {
                    const select = document.getElementById('exampleFormControlSelect1');
                    // Remove all options except the first (placeholder)
                    while (select.options.length > 1) {
                        select.remove(1);
                    }
                    data.data.forEach(role => {
                        const option = document.createElement('option');
                        option.value = role.name; // Use role.name as value
                        option.text = role.name;
                        select.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error fetching roles:', error);
                });

            fetch(`/api/users/{{ $id }}`)
                .then(response => response.json())
                .then(data => {
                    if (data.data) {
                        document.getElementById('exampleInputUsername1').value = data.data.name || '';
                        document.getElementById('exampleInputEmail1').value = data.data.email || '';
                        // Password field is usually left blank for security
                        const roleSelect = document.getElementById('exampleFormControlSelect1');
                        let userRole = data.data.role;
                        if (!userRole && Array.isArray(data.data.roles) && data.data.roles.length > 0) {
                            userRole = data.data.roles[0].name;
                        }
                        if (userRole) {
                            for (let i = 0; i < roleSelect.options.length; i++) {
                                if (roleSelect.options[i].value === userRole) {
                                    roleSelect.selectedIndex = i;
                                    break;
                                }
                            }
                        }
                    }
                })
                .catch(error => {
                    console.error('Error fetching user data:', error);
                });

            const form = document.querySelector('.forms-sample');
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const name = document.getElementById('exampleInputUsername1').value;
                const email = document.getElementById('exampleInputEmail1').value;
                const password = document.getElementById('exampleInputPassword1').value;
                const roleSelect = document.getElementById('exampleFormControlSelect1');
                const role = roleSelect.value;

                fetch(`/api/users/{{ $id }}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Authorization': `Bearer ${token}`,
                            'X-CSRF-TOKEN': csrf_token,
                        },
                        body: JSON.stringify({
                            name: name,
                            email: email,
                            password: password,
                            role: role // Use 'role' instead of 'role_id'
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.message && data.user) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Pengguna berhasil diperbarui!',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = "{{ route('users.index') }}";
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: data.message || 'Gagal Memperbarui Pengguna.'
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Gagal Memperbarui Pengguna.'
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
