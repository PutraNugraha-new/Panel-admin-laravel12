<nav class="sidebar">
    <div class="sidebar-header">
        <a href="#" class="sidebar-brand">
            SI<span>PERJADIN</span>
        </a>
        <div class="sidebar-toggler not-active">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    <div class="sidebar-body">
        <ul class="nav" id="sidebarNav">
            <!-- Main Menu -->
            <li class="nav-item nav-category">Main</li>
            <li class="nav-item {{ active_class(['dashboard']) }} {{ request()->is('/') ? 'active' : '' }}">
                <a href="{{ url('dashboard') }}" class="nav-link">
                    <i class="link-icon" data-lucide="home"></i>
                    <span class="link-title">Dashboard</span>
                </a>
            </li>

            <!-- Perjalanan Dinas -->
            <li class="nav-item nav-category">Perjalanan Dinas</li>
            <li
                class="nav-item {{ active_class(['business-trips/*']) }} {{ request()->is('business-trips*') ? 'active' : '' }}">
                <a href="" class="nav-link">
                    <i class="link-icon" data-lucide="map-pin"></i>
                    <span class="link-title">Perjalanan Dinas</span>
                </a>
            </li>
            <li
                class="nav-item {{ active_class(['trip-requests/*']) }} {{ request()->is('trip-requests*') ? 'active' : '' }}">
                <a href="" class="nav-link">
                    <i class="link-icon" data-lucide="plus-circle"></i>
                    <span class="link-title">Pengajuan Baru</span>
                </a>
            </li>

            <!-- Approval & Verifikasi -->
            <li class="nav-item nav-category">Approval & Verifikasi</li>
            <li
                class="nav-item {{ active_class(['trip-approvals/*']) }} {{ request()->is('trip-approvals*') ? 'active' : '' }}">
                <a href="" class="nav-link">
                    <i class="link-icon" data-lucide="check-circle"></i>
                    <span class="link-title">Persetujuan</span>
                    {{-- @if ($pendingApprovals > 0)
                        <span class="badge bg-warning ms-2">{{ $pendingApprovals }}</span>
                    @endif --}}
                </a>
            </li>
            <li
                class="nav-item {{ active_class(['trip-reports/*']) }} {{ request()->is('trip-reports*') ? 'active' : '' }}">
                <a href="" class="nav-link">
                    <i class="link-icon" data-lucide="file-check"></i>
                    <span class="link-title">Verifikasi Laporan</span>
                    {{-- @if ($pendingReports > 0)
                        <span class="badge bg-info ms-2">{{ $pendingReports }}</span>
                    @endif --}}
                </a>
            </li>

            <!-- Keuangan -->
            <li class="nav-item nav-category">Keuangan</li>
            <li class="nav-item {{ active_class(['expenses/*']) }} {{ request()->is('expenses*') ? 'active' : '' }}">
                <a href="" class="nav-link">
                    <i class="link-icon" data-lucide="dollar-sign"></i>
                    <span class="link-title">Pengeluaran</span>
                </a>
            </li>
            <li
                class="nav-item {{ active_class(['budget-allocations/*']) }} {{ request()->is('budget-allocations*') ? 'active' : '' }}">
                <a href="" class="nav-link">
                    <i class="link-icon" data-lucide="pie-chart"></i>
                    <span class="link-title">Alokasi Anggaran</span>
                </a>
            </li>
            <li
                class="nav-item {{ active_class(['disbursements/*']) }} {{ request()->is('disbursements*') ? 'active' : '' }}">
                <a href="" class="nav-link">
                    <i class="link-icon" data-lucide="credit-card"></i>
                    <span class="link-title">Pencairan Dana</span>
                </a>
            </li>

            <!-- Laporan -->
            <li class="nav-item nav-category">Laporan</li>
            <li class="nav-item {{ active_class(['reports/*']) }} {{ request()->is('reports*') ? 'active' : '' }}">
                <a href="#" class="nav-link" data-bs-toggle="collapse" data-bs-target="#reportsSubmenu"
                    aria-expanded="false" aria-controls="reportsSubmenu">
                    <i class="link-icon" data-lucide="bar-chart"></i>
                    <span class="link-title">Laporan</span>
                    <i class="link-arrow" data-lucide="chevron-down"></i>
                </a>
                <div class="collapse" id="reportsSubmenu">
                    <ul class="nav sub-menu">
                        <li class="nav-item">
                            <a href="" class="nav-link {{ request()->is('reports/summary*') ? 'active' : '' }}">
                                <span class="link-title">Rekap Perjalanan</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="" class="nav-link {{ request()->is('reports/budget*') ? 'active' : '' }}">
                                <span class="link-title">Laporan Anggaran</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href=""
                                class="nav-link {{ request()->is('reports/department*') ? 'active' : '' }}">
                                <span class="link-title">Per Bidang</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="" class="nav-link {{ request()->is('reports/monthly*') ? 'active' : '' }}">
                                <span class="link-title">Bulanan</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Master Data -->
            <li class="nav-item nav-category">Master Data</li>
            <li
                class="nav-item {{ active_class(['departments/*']) }} {{ request()->is('departments*') ? 'active' : '' }}">
                <a href="{{ route('departments.index') }}" class="nav-link">
                    <i class="link-icon" data-lucide="building"></i>
                    <span class="link-title">Bidang</span>
                </a>
            </li>
            <li
                class="nav-item {{ active_class(['positions/*']) }} {{ request()->is('positions*') ? 'active' : '' }}">
                <a href="" class="nav-link">
                    <i class="link-icon" data-lucide="briefcase"></i>
                    <span class="link-title">Jabatan</span>
                </a>
            </li>
            <li
                class="nav-item {{ active_class(['expense-categories/*']) }} {{ request()->is('expense-categories*') ? 'active' : '' }}">
                <a href="" class="nav-link">
                    <i class="link-icon" data-lucide="tag"></i>
                    <span class="link-title">Kategori Pengeluaran</span>
                </a>
            </li>

            <!-- System Management -->
            <li class="nav-item nav-category">System Management</li>
            <li class="nav-item {{ active_class(['users/*']) }} {{ request()->is('users*') ? 'active' : '' }}">
                <a href="{{ route('users.index') }}" class="nav-link">
                    <i class="link-icon" data-lucide="users"></i>
                    <span class="link-title">Users</span>
                </a>
            </li>
            <li class="nav-item {{ active_class(['roles/*']) }} {{ request()->is('roles*') ? 'active' : '' }}">
                <a href="{{ route('roles.index') }}" class="nav-link">
                    <i class="link-icon" data-lucide="shield"></i>
                    <span class="link-title">Peran</span>
                </a>
            </li>
            <li
                class="nav-item {{ active_class(['system-settings/*']) }} {{ request()->is('system-settings*') ? 'active' : '' }}">
                <a href="" class="nav-link">
                    <i class="link-icon" data-lucide="settings"></i>
                    <span class="link-title">Pengaturan Sistem</span>
                </a>
            </li>
            <li class="nav-item {{ active_class(['logs/*']) }} {{ request()->is('logs*') ? 'active' : '' }}">
                <a href="{{ route('logs.index') }}" class="nav-link">
                    <i class="link-icon" data-lucide="file-text"></i>
                    <span class="link-title">Logs</span>
                </a>
            </li>
        </ul>
    </div>
</nav>
