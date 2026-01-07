@php
    $activeGuard = null;
    foreach (['admin', 'teacher', 'web'] as $guard) {
        if (auth($guard)->check()) {
            $activeGuard = $guard;
            break;
        }
    }

    $brand = [
        'title' => 'LearnHub',
        'subtitle' => 'Portal Pengguna',
        'route' => route('login'),
    ];

    if ($activeGuard === 'web') {
        $brand['subtitle'] = 'Portal Mahasiswa';
        $brand['route'] = route('dashboard');
    } elseif ($activeGuard === 'teacher') {
        $brand['subtitle'] = 'Portal Pengajar';
        $brand['route'] = route('teacher.dashboard');
    } elseif ($activeGuard === 'admin') {
        $brand['subtitle'] = 'Portal Admin';
        $brand['route'] = route('admin.dashboard');
    }
@endphp
<div id="kt_app_sidebar" class="app-sidebar flex-column bg-body border-end" data-kt-drawer="true" data-kt-drawer-name="app-sidebar"
    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="290px"
    data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
    <!--begin::Logo-->
    <div class="app-sidebar-logo px-6 py-5" id="kt_app_sidebar_logo" style="border-bottom: 1px solid #e5e7eb87;">
        <a href="{{ $brand['route'] }}" class="text-decoration-none">
            <div class="d-flex align-items-center mb-4">
                <i class="ki-duotone ki-book fs-2x me-2 text-body">
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                    <span class="path4"></span>
                </i>
                <div class="d-flex flex-column">
                    <span class="fw-bold fs-4 text-body">{{ $brand['title'] }}</span>
                    <span class="fs-7 text-muted">{{ $brand['subtitle'] }}</span>
                </div>
            </div>
        </a>
    </div>
    <!--end::Logo-->

    <!--begin::sidebar menu-->
    <div class="app-sidebar-menu overflow-hidden flex-column-fluid">
        <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper">
            <div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-4" data-kt-scroll="true"
                data-kt-scroll-activate="true" data-kt-scroll-height="auto"
                data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
                data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px"
                data-kt-scroll-save-state="true">
                <div class="menu menu-column menu-rounded menu-sub-indention fw-semibold d-flex flex-column h-100"
                    id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">

                    <style>
                        .sidebar-menu-item {
                            margin-bottom: 4px;
                        }

                        .sidebar-menu-item .menu-link {
                            padding: 12px 16px;
                            border-radius: 8px;
                            transition: all 0.2s ease;
                            color: var(--bs-body-color);
                            display: flex;
                            align-items: center;
                            text-decoration: none;
                        }

                        .sidebar-menu-item .menu-link:hover {
                            background-color: var(--bs-secondary-bg);
                            text-decoration: none;
                        }

                        .sidebar-menu-item .menu-link.active {
                            background-color: #000000;
                            color: #ffffff;
                        }

                        [data-bs-theme="dark"] .sidebar-menu-item .menu-link.active {
                            background-color: #ffffff;
                            color: #000000;
                        }

                        [data-bs-theme="dark"] .sidebar-menu-item .menu-link.active .menu-icon {
                            color: #000000;
                        }

                        .sidebar-menu-item .menu-link .menu-icon {
                            margin-right: 12px;
                            font-size: 20px;
                            width: 24px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        }

                        .sidebar-menu-item .menu-link .menu-title {
                            font-size: 15px;
                            font-weight: 500;
                        }

                        .sidebar-menu-item .menu-link.active .menu-icon {
                            color: #ffffff;
                        }

                        .sidebar-logout .menu-link {
                            color: #ef4444;
                            padding: 12px 16px;
                            border-radius: 8px;
                            display: flex;
                            align-items: center;
                            transition: all 0.2s ease;
                        }

                        .sidebar-logout .menu-link:hover {
                            background-color: rgba(239, 68, 68, 0.1);
                            text-decoration: none;
                        }

                        [data-bs-theme="dark"] .sidebar-logout .menu-link:hover {
                            background-color: rgba(239, 68, 68, 0.2);
                        }

                        .sidebar-logout .menu-link .menu-icon {
                            margin-right: 12px;
                            font-size: 20px;
                            width: 24px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        }

                        .sidebar-logout .menu-link .menu-title {
                            font-size: 15px;
                            font-weight: 500;
                        }
                    </style>

                    @if ($activeGuard === 'web')
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                href="{{ route('dashboard') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-element-11">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Dashboard</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('courses*') ? 'active' : '' }}"
                                href="{{ route('courses.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-book-open">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Mata Kuliah Saya</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('assignments*') ? 'active' : '' }}"
                                href="{{ route('assignments.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-document">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Tugas & Kuis</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('grades*') ? 'active' : '' }}"
                                href="{{ route('grades.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-medal-star">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Nilai Saya</span>
                            </a>
                        </div>
                        <!-- <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('certificates*') ? 'active' : '' }}"
                                href="{{ route('certificates.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-award">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Sertifikat</span>
                            </a>
                        </div> -->
                    @elseif ($activeGuard === 'teacher')
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}"
                                href="{{ route('teacher.dashboard') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-element-11">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Dashboard</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('teacher.classes*') ? 'active' : '' }}"
                                href="{{ route('teacher.classes.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-teacher">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Kelas Saya</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('teacher.materials*') ? 'active' : '' }}"
                                href="{{ route('teacher.materials.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-folder">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Materi</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('teacher.assignments*') ? 'active' : '' }}"
                                href="{{ route('teacher.assignments.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-file-sheet">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Tugas</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('teacher.grades*') ? 'active' : '' }}"
                                href="{{ route('teacher.grades.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-medal-star">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Nilai Mahasiswa</span>
                            </a>
                        </div>
                    @elseif ($activeGuard === 'admin')
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                href="{{ route('admin.dashboard') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-element-11">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Dashboard</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}"
                                href="{{ route('admin.users.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-profile-user">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Manajemen Pengguna</span>
                            </a>
                        </div>
                        <!-- <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('admin.roles*') ? 'active' : '' }}"
                                href="{{ route('admin.roles.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-shield-tick">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Manajemen Role</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('admin.permissions*') ? 'active' : '' }}"
                                href="{{ route('admin.permissions.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-lock-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Manajemen Permission</span>
                            </a>
                        </div> -->
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('admin.course-categories*') ? 'active' : '' }}"
                                href="{{ route('admin.course-categories.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-category">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Kategori Kursus</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('admin.courses*') ? 'active' : '' }}"
                                href="{{ route('admin.courses.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-book-open">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Manajemen Kursus</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('admin.course-classes*') ? 'active' : '' }}"
                                href="{{ route('admin.course-classes.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-book">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Manajemen Kelas</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('admin.modules*') ? 'active' : '' }}"
                                href="{{ route('admin.modules.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-folder">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Manajemen Materi</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('admin.assignments*') ? 'active' : '' }}"
                                href="{{ route('admin.assignments.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-document">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Manajemen Tugas</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('admin.statistics*') ? 'active' : '' }}"
                                href="{{ route('admin.statistics.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-chart-simple">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Statistik Sistem</span>
                            </a>
                        </div>
                        <div class="sidebar-menu-item">
                            <a class="menu-link {{ request()->routeIs('admin.learning-reports*') ? 'active' : '' }}"
                                href="{{ route('admin.learning-reports.index') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-document">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Laporan Belajar</span>
                            </a>
                        </div>
                        <!-- <div class="sidebar-menu-item">
                            <a class="menu-link"
                                href="#">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-setting-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Pengaturan Sistem</span>
                            </a>
                        </div> -->
                    @else
                        <div class="sidebar-menu-item">
                            <a class="menu-link" href="{{ route('login') }}">
                                <span class="menu-icon">
                                    <i class="ki-duotone ki-lock-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </span>
                                <span class="menu-title">Silakan Masuk</span>
                            </a>
                        </div>
                    @endif

                    <div class="sidebar-logout mt-auto">
                        <a class="menu-link" href="#"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <span class="menu-icon">
                                <i class="ki-duotone ki-exit-right">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                            </span>
                            <span class="menu-title">Keluar</span>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
