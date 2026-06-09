<aside class="left-sidebar with-vertical">
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between px-4 py-4">
            <a href="{{ url('/') }}" class="text-nowrap d-flex align-items-center gap-2 text-white text-decoration-none">
                <i class="fa-solid fa-shield-virus text-2xl"></i>
                <span class="font-display fw-bold fs-5">SIGAP-TB</span>
            </a>
            <a href="javascript:void(0)" class="sidebartoggler ms-auto text-decoration-none fs-5 d-block d-xl-none text-white">
                <i class="ti ti-x"></i>
            </a>
        </div>

        <nav class="sidebar-nav scroll-sidebar" data-simplebar>
            <ul id="sidebarnav">

                <li class="nav-small-cap" id="get-url">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">HOME</span>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('admin.dashboard') }}" aria-expanded="false">
                        <span>
                            <i class="ti ti-layout-grid"></i>
                        </span>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>

                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">DATA SKRINING TB</span>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('admin.skrining.index') }}" aria-expanded="false">
                        <span>
                            <i class="ti ti-stethoscope"></i>
                        </span>
                        <span class="hide-menu">Riwayat Skrining</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('admin.penduduk.index') }}" aria-expanded="false">
                        <span>
                            <i class="ti ti-users"></i>
                        </span>
                        <span class="hide-menu">Data Penduduk</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="javascript:void(0)" aria-expanded="false">
                        <span>
                            <i class="ti ti-users-group"></i>
                        </span>
                        <span class="hide-menu">Data Pasien Suspek</span>
                        <span class="badge bg-danger rounded-3 ms-auto">5</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="javascript:void(0)" aria-expanded="false">
                        <span>
                            <i class="ti ti-file-analytics"></i>
                        </span>
                        <span class="hide-menu">Laporan Bulanan</span>
                    </a>
                </li>

                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">PENGATURAN MASTER</span>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
                        <span class="d-flex">
                            <i class="ti ti-list-check"></i>
                        </span>
                        <span class="hide-menu">Master Kuesioner</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
                        <li class="sidebar-item">
                            <a href="{{ route('admin.pertanyaan-skrining.index') }}" class="sidebar-link">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-circle"></i>
                                </div>
                                <span class="hide-menu">Keluhan Utama</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ route('admin.pertanyaan-skrining.index') }}" class="sidebar-link">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-circle"></i>
                                </div>
                                <span class="hide-menu">Info & Komorbid</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="javascript:void(0)" aria-expanded="false">
                        <span>
                            <i class="ti ti-building-hospital"></i>
                        </span>
                        <span class="hide-menu">Fasyankes Rujukan</span>
                    </a>
                </li>

                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">AKUN & OTORISASI</span>
                </li>

                @can('manage_users')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('admin.users.index') }}" aria-expanded="false">
                            <span>
                                <i class="ti ti-user-circle"></i>
                            </span>
                            <span class="hide-menu">Pengguna Aplikasi</span>
                        </a>
                    </li>
                @endcan

                @can('manage_roles')
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('admin.roles.index') }}" aria-expanded="false">
                            <span>
                                <i class="ti ti-shield-lock"></i>
                            </span>
                            <span class="hide-menu">Peran & Hak Akses</span>
                        </a>
                    </li>
                @endcan

            </ul>
        </nav>

        <div class="fixed-profile p-3 mx-4 mb-2 bg-secondary-subtle rounded mt-3">
            <div class="hstack gap-3">
                <div class="john-img">
                    <img src="{{ asset('build/assets/images/profile/user-1.jpg') }}" class="rounded-circle"
                        width="40" height="40" alt="profile-img" />
                </div>
                <div class="john-title">
                    <h6 class="mb-0 fs-4 fw-semibold text-truncate" style="max-width: 100px;"
                        title="{{ auth()->user()->name }}">
                        {{ auth()->user()->name }}
                    </h6>
                    <span
                        class="fs-2 text-capitalize">{{ auth()->user()->roles->pluck('name')->first() ?? 'Admin' }}</span>
                </div>
                <a href="#" class="btn btn-outline-danger border-0 bg-transparent text-danger ms-auto"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();" title="Logout">
                    <i class="ti ti-power fs-6"></i>
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>

    </div>
</aside>
