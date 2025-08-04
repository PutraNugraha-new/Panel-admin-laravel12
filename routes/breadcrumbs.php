<?php

use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Dashboard
Breadcrumbs::for('dashboard', function (BreadcrumbTrail $trail) {
    $trail->push('Beranda', route('dashboard'));
});

// Dashboard > Profile
Breadcrumbs::for('profile.edit', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Profil', route('profile.edit'));
});

// Dashboard > Users
Breadcrumbs::for('users.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Pengguna', route('users.index'));
});
// Dashboard > Users > create
Breadcrumbs::for('users.create', function (BreadcrumbTrail $trail) {
    $trail->parent('users.index');
    $trail->push('Tambah Pengguna', route('users.create'));
});
// Dashboard > Users > edit
Breadcrumbs::for('users.edit', function (BreadcrumbTrail $trail, $id) {
    $trail->parent('users.index');
    $trail->push('Edit Pengguna', route('users.edit', $id));
});

// Dashboard > Roles
Breadcrumbs::for('roles.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Peran', route('roles.index'));
});

// Dashboard > Roles > create
Breadcrumbs::for('roles.create', function (BreadcrumbTrail $trail) {
    $trail->parent('roles.index');
    $trail->push('Tambah Peran', route('roles.create'));
});

// Dashboard > Roles > edit
Breadcrumbs::for('roles.edit', function (BreadcrumbTrail $trail, $id) {
    $trail->parent('roles.index');
    $trail->push('Edit Peran', route('roles.edit', $id));
});

// Dashboard > Log
Breadcrumbs::for('logs.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Log Aktivitas', route('logs.index'));
});

// Dashboard > Departments
Breadcrumbs::for('departments.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Bidang', route('departments.index'));
});
// Dashboard > Departments > create
Breadcrumbs::for('departments.create', function (BreadcrumbTrail $trail) {
    $trail->parent('departments.index');
    $trail->push('Tambah Bidang', route('departments.create'));
});
// Dashboard > Departments > edit
Breadcrumbs::for('departments.edit', function (BreadcrumbTrail $trail, $id) {
    $trail->parent('departments.index');
    $trail->push('Edit Bidang', route('departments.edit', $id));
});

// Dashboard > Positions
Breadcrumbs::for('positions.index', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Jabatan', route('positions.index'));
});
// Dashboard > Positions > create
Breadcrumbs::for('positions.create', function (BreadcrumbTrail $trail) {
    $trail->parent('positions.index');
    $trail->push('Tambah Jabatan', route('positions.create'));
});
// Dashboard > Positions > edit
Breadcrumbs::for('positions.edit', function (BreadcrumbTrail $trail, $id) {
    $trail->parent('positions.index');
    $trail->push('Edit Jabatan', route('positions.edit', $id));
});
