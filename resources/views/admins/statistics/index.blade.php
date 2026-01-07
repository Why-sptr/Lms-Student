@extends('layouts.master')

@section('content')
<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid mt-5" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-xxl">
                
                <!--begin::Header-->
                <div class="mb-8">
                    <h1 class="text-dark fw-bold fs-2x mb-2">Statistik Sistem</h1>
                    <p class="text-gray-600 fw-semibold fs-6 mb-0">Analisis data dan aktivitas pengguna sistem</p>
                </div>
                <!--end::Header-->

                <!--begin::Stats Cards-->
                <div class="row g-6 g-xl-9 mb-8">
                    <!--begin::Card - Total Pengguna-->
                    <div class="col-md-6 col-xl-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <span class="text-gray-700 fw-semibold fs-5">Total Pengguna</span>
                                    <i class="ki-duotone ki-profile-user fs-2x text-gray-400">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="text-dark fw-bold fs-2x mb-2">{{ $stats['total_users'] }}</span>
                                    <span class="text-gray-600 fw-semibold fs-6">{{ $stats['dosen_count'] }} Dosen • {{ $stats['mahasiswa_count'] }} Mahasiswa</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Card-->

                    <!--begin::Card - Mata Kuliah-->
                    <div class="col-md-6 col-xl-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <span class="text-gray-700 fw-semibold fs-5">Mata Kuliah</span>
                                    <i class="ki-duotone ki-book fs-2x text-gray-400">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="text-dark fw-bold fs-2x mb-2">{{ $stats['total_courses'] }}</span>
                                    <span class="text-gray-600 fw-semibold fs-6">Semester aktif</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Card-->

                    <!--begin::Card - Total Pendaftaran-->
                    <div class="col-md-6 col-xl-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <span class="text-gray-700 fw-semibold fs-5">Total Pendaftaran</span>
                                    <i class="ki-duotone ki-chart-simple fs-2x text-gray-400">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="text-dark fw-bold fs-2x mb-2">{{ $stats['total_enrollments'] }}</span>
                                    <span class="text-success fw-semibold fs-6">
                                        <i class="ki-duotone ki-arrow-up fs-5">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        +12.5% dari semester lalu
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Card-->

                    <!--begin::Card - Pengguna Aktif-->
                    <div class="col-md-6 col-xl-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <span class="text-gray-700 fw-semibold fs-5">Pengguna Aktif</span>
                                    <i class="ki-duotone ki-chart-line fs-2x text-gray-400">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="text-dark fw-bold fs-2x mb-2">{{ $stats['active_users'] }}</span>
                                    <span class="text-gray-600 fw-semibold fs-6">Aktif 7 hari terakhir</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
                <!--end::Stats Cards-->

                <!--begin::Tabs-->
                <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-8 fs-5 fw-bold border-0">
                    <li class="nav-item">
                        <a class="nav-link text-active-dark pb-4 active" data-bs-toggle="tab" href="#kt_tab_overview">Overview</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-active-dark pb-4" data-bs-toggle="tab" href="#kt_tab_enrollment">Pendaftaran</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-active-dark pb-4" data-bs-toggle="tab" href="#kt_tab_courses">Mata Kuliah</a>
                    </li>
                </ul>
                <!--end::Tabs-->

                <!--begin::Tab content-->
                <div class="tab-content" id="myTabContent">
                    <!--begin::Tab pane Overview-->
                    <div class="tab-pane fade show active" id="kt_tab_overview" role="tabpanel">
                        <div class="row g-6 g-xl-9">
                            <!--begin::Col - Distribusi Pengguna-->
                            <div class="col-xl-6">
                                <div class="card h-100">
                                    <div class="card-header border-0 pt-6">
                                        <h3 class="card-title align-items-start flex-column">
                                            <span class="card-label fw-bold text-dark fs-3">Distribusi Pengguna</span>
                                        </h3>
                                    </div>
                                    <div class="card-body pt-2">
                                        @php
                                            $totalDist = $distribution['mahasiswa'] + $distribution['dosen'] + $distribution['admin'];
                                            $mahasiswaPercent = $totalDist > 0 ? round(($distribution['mahasiswa'] / $totalDist) * 100) : 0;
                                            $dosenPercent = $totalDist > 0 ? round(($distribution['dosen'] / $totalDist) * 100) : 0;
                                            $adminPercent = $totalDist > 0 ? round(($distribution['admin'] / $totalDist) * 100) : 0;
                                        @endphp
                                        <!--begin::Item-->
                                        <div class="d-flex align-items-center justify-content-between mb-6">
                                            <span class="text-gray-700 fw-semibold fs-5">Mahasiswa</span>
                                            <div class="d-flex align-items-center">
                                                <div class="w-200px me-3">
                                                    <div class="progress h-8px w-100 bg-light-primary">
                                                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $mahasiswaPercent }}%" aria-valuenow="{{ $mahasiswaPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                                <span class="text-dark fw-bold fs-4">{{ $distribution['mahasiswa'] }}</span>
                                            </div>
                                        </div>
                                        <!--end::Item-->

                                        <!--begin::Item-->
                                        <div class="d-flex align-items-center justify-content-between mb-6">
                                            <span class="text-gray-700 fw-semibold fs-5">Dosen</span>
                                            <div class="d-flex align-items-center">
                                                <div class="w-200px me-3">
                                                    <div class="progress h-8px w-100 bg-light-info">
                                                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ $dosenPercent }}%" aria-valuenow="{{ $dosenPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                                <span class="text-dark fw-bold fs-4">{{ $distribution['dosen'] }}</span>
                                            </div>
                                        </div>
                                        <!--end::Item-->

                                        <!--begin::Item-->
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="text-gray-700 fw-semibold fs-5">Admin</span>
                                            <div class="d-flex align-items-center">
                                                <div class="w-200px me-3">
                                                    <div class="progress h-8px w-100 bg-light-warning">
                                                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $adminPercent }}%" aria-valuenow="{{ $adminPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                                <span class="text-dark fw-bold fs-4">{{ $distribution['admin'] }}</span>
                                            </div>
                                        </div>
                                        <!--end::Item-->
                                    </div>
                                </div>
                            </div>
                            <!--end::Col-->

                            <!--begin::Col - Aktivitas Bulanan-->
                            <div class="col-xl-6">
                                <div class="card h-100">
                                    <div class="card-header border-0 pt-6">
                                        <h3 class="card-title align-items-start flex-column">
                                            <span class="card-label fw-bold text-dark fs-3">Aktivitas Bulanan</span>
                                        </h3>
                                    </div>
                                    <div class="card-body pt-2">
                                        @foreach($monthly_activity as $month => $count)
                                        <!--begin::Item-->
                                        <div class="d-flex align-items-center justify-content-between mb-5">
                                            <span class="text-gray-700 fw-semibold fs-6">{{ $month }}</span>
                                            <div class="d-flex align-items-center flex-grow-1 ms-5">
                                                <div class="progress h-10px flex-grow-1 me-4 bg-light">
                                                    <div class="progress-bar bg-dark" role="progressbar" style="width: {{ ($count / 600) * 100 }}%" aria-valuenow="{{ $count }}" aria-valuemin="0" aria-valuemax="600"></div>
                                                </div>
                                                <span class="text-dark fw-bold fs-4">{{ $count }}</span>
                                            </div>
                                        </div>
                                        <!--end::Item-->
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <!--end::Col-->
                        </div>
                    </div>
                    <!--end::Tab pane-->

                    <!--begin::Tab pane Pendaftaran-->
                    <div class="tab-pane fade" id="kt_tab_enrollment" role="tabpanel">
                        <div class="card">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-dark fs-3">Statistik Pendaftaran</span>
                                </h3>
                            </div>
                            <div class="card-body pt-2">
                                <div class="row g-6 mb-8">
                                    <!--begin::Stat-->
                                    <div class="col-md-4">
                                        <div class="bg-light rounded p-6">
                                            <span class="text-gray-700 fw-semibold d-block mb-2">Rata-rata per Mata Kuliah</span>
                                            <span class="text-dark fw-bold fs-2x">{{ $enrollment_stats['avg_per_course'] }}</span>
                                        </div>
                                    </div>
                                    <!--end::Stat-->

                                    <!--begin::Stat-->
                                    <div class="col-md-4">
                                        <div class="bg-light rounded p-6">
                                            <span class="text-gray-700 fw-semibold d-block mb-2">Pendaftaran Tertinggi</span>
                                            <span class="text-dark fw-bold fs-2x">{{ $enrollment_stats['highest'] }}</span>
                                        </div>
                                    </div>
                                    <!--end::Stat-->

                                    <!--begin::Stat-->
                                    <div class="col-md-4">
                                        <div class="bg-light rounded p-6">
                                            <span class="text-gray-700 fw-semibold d-block mb-2">Pendaftaran Terendah</span>
                                            <span class="text-dark fw-bold fs-2x">{{ $enrollment_stats['lowest'] }}</span>
                                        </div>
                                    </div>
                                    <!--end::Stat-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Tab pane-->

                    <!--begin::Tab pane Mata Kuliah-->
                    <div class="tab-pane fade" id="kt_tab_courses" role="tabpanel">
                        <div class="card">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label fw-bold text-dark fs-3">Mata Kuliah Terpopuler</span>
                                </h3>
                            </div>
                            <div class="card-body pt-2">
                                @foreach($popular_courses as $index => $course)
                                <!--begin::Item-->
                                <div class="d-flex align-items-center mb-7">
                                    <div class="symbol symbol-50px me-5">
                                        <span class="symbol-label bg-dark text-white fw-bold fs-3">{{ $index + 1 }}</span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <a href="#" class="text-dark fw-bold text-hover-primary fs-5 mb-1 d-block">{{ $course['name'] }}</a>
                                        <span class="text-muted fw-semibold d-block fs-6">{{ $course['code'] }}</span>
                                    </div>
                                    <div class="text-end">
                                        <span class="text-dark fw-bold fs-2">{{ $course['students'] }}</span>
                                        <span class="text-muted fw-semibold d-block fs-7">mahasiswa</span>
                                    </div>
                                </div>
                                @if($index < count($popular_courses) - 1)
                                <div class="separator separator-dashed mb-6"></div>
                                @endif
                                <!--end::Item-->
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <!--end::Tab pane-->
                </div>
                <!--end::Tab content-->

            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
</div>
<!--end::Main-->
@endsection

@push('scripts')
<script>
    // Tab switching with smooth transition
    $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        // Animation or any additional functionality
    });
</script>
@endpush
