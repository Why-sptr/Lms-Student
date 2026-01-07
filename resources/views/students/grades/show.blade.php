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
                
                <!--begin::Breadcrumb-->
                <div class="mb-6">
                    <a href="{{ route('grades.index') }}" class="text-gray-600 text-hover-primary fw-semibold fs-6">
                        <i class="ki-duotone ki-arrow-left fs-3 me-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Kembali ke Nilai Saya
                    </a>
                </div>
                <!--end::Breadcrumb-->

                <!--begin::Grade Header-->
                <div class="card mb-6">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="mb-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="badge badge-light fs-5 fw-bold me-3">{{ $grade['course_code'] }}</span>
                                        <span class="text-gray-600 fw-semibold fs-5">{{ $grade['course'] }}</span>
                                    </div>
                                    <h1 class="text-dark fw-bold fs-2x mb-0">{{ $grade['assignment'] }}</h1>
                                </div>

                                <div class="separator my-5"></div>

                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="d-flex align-items-center">
                                            <i class="ki-duotone ki-calendar fs-2x text-gray-600 me-3">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <div>
                                                <span class="text-gray-600 fw-semibold d-block fs-7">Tanggal Penilaian</span>
                                                <span class="text-dark fw-bold fs-5">{{ \Carbon\Carbon::parse($grade['graded_at'])->format('d/m/Y H:i') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="d-flex align-items-center">
                                            <i class="ki-duotone ki-check-circle fs-2x text-success me-3">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <div>
                                                <span class="text-gray-600 fw-semibold d-block fs-7">Diserahkan</span>
                                                <span class="text-dark fw-bold fs-5">{{ \Carbon\Carbon::parse($grade['submitted_at'])->format('d/m/Y H:i') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="card border border-gray-300 bg-light">
                                    <div class="card-body text-center">
                                        <span class="text-gray-700 fw-semibold d-block fs-6 mb-2">Nilai Anda</span>
                                        <div class="mb-3">
                                            <span class="text-{{ $grade['percentage'] >= 80 ? 'success' : ($grade['percentage'] >= 70 ? 'primary' : 'warning') }} fw-bold" style="font-size: 3rem;">
                                                {{ $grade['score'] }}
                                            </span>
                                            <span class="text-gray-600 fw-bold fs-2x">/{{ $grade['max_score'] }}</span>
                                        </div>
                                        <div class="mb-3">
                                            @php
                                                $badgeClass = 'warning';
                                                if (in_array($grade['grade'], ['A', 'A-'])) $badgeClass = 'success';
                                                elseif (in_array($grade['grade'], ['B+', 'B', 'B-'])) $badgeClass = 'primary';
                                            @endphp
                                            <span class="badge badge-{{ $badgeClass }} fw-bold fs-2 px-4 py-3">
                                                {{ $grade['grade'] }}
                                            </span>
                                        </div>
                                        <span class="text-gray-600 fw-semibold fs-5">{{ $grade['percentage'] }}%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Grade Header-->

                <!--begin::Content-->
                <div class="row g-6">
                    <!--begin::Main Content-->
                    <div class="col-lg-8">
                        <!--begin::Feedback-->
                        <div class="card mb-6">
                            <div class="card-header">
                                <h3 class="card-title fw-bold text-dark fs-3">Feedback dari Dosen</h3>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-primary d-flex align-items-center mb-0">
                                    <i class="ki-duotone ki-information-5 fs-2x me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                    <div>
                                        <p class="text-dark fw-semibold fs-5 mb-0">{{ $grade['feedback'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Feedback-->

                        <!--begin::Submission Details-->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title fw-bold text-dark fs-3">Detail Pengumpulan</h3>
                            </div>
                            <div class="card-body">
                                <div class="d-flex flex-column">
                                    <div class="d-flex align-items-center mb-5">
                                        <i class="ki-duotone ki-file fs-2x text-primary me-4">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <div class="flex-grow-1">
                                            <span class="text-dark fw-bold fs-6 d-block mb-1">File Tugas Anda</span>
                                            <span class="text-gray-600 fw-semibold fs-7">Diserahkan pada {{ \Carbon\Carbon::parse($grade['submitted_at'])->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <a href="#" class="btn btn-sm btn-light-primary">Download</a>
                                    </div>

                                    <div class="separator my-3"></div>

                                    <div class="d-flex align-items-center">
                                        <i class="ki-duotone ki-user fs-2x text-gray-600 me-4">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <div>
                                            <span class="text-gray-600 fw-semibold d-block fs-7">Dinilai oleh</span>
                                            <span class="text-dark fw-bold fs-6">Dr. Budi Santoso, M.Kom</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Submission Details-->
                    </div>
                    <!--end::Main Content-->

                    <!--begin::Sidebar-->
                    <div class="col-lg-4">
                        <!--begin::Stats-->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title fw-bold text-dark fs-4">Statistik Nilai</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-5">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-gray-700 fw-semibold fs-6">Nilai Tertinggi</span>
                                        <span class="text-dark fw-bold fs-5">100</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-gray-700 fw-semibold fs-6">Rata-rata Kelas</span>
                                        <span class="text-dark fw-bold fs-5">75</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-gray-700 fw-semibold fs-6">Nilai Terendah</span>
                                        <span class="text-dark fw-bold fs-5">45</span>
                                    </div>
                                </div>

                                <div class="separator my-5"></div>

                                <div>
                                    <span class="text-gray-700 fw-semibold d-block fs-6 mb-3">Performa Anda</span>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="progress h-8px bg-light">
                                                <div class="progress-bar bg-{{ $grade['percentage'] >= 80 ? 'success' : ($grade['percentage'] >= 70 ? 'primary' : 'warning') }}" 
                                                     role="progressbar" 
                                                     style="width: {{ $grade['percentage'] }}%" 
                                                     aria-valuenow="{{ $grade['percentage'] }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                </div>
                                            </div>
                                        </div>
                                        <span class="text-dark fw-bold fs-6 ms-3">{{ $grade['percentage'] }}%</span>
                                    </div>
                                    <p class="text-gray-600 fw-semibold fs-7 mt-2 mb-0">
                                        Nilai Anda {{ $grade['percentage'] >= 75 ? 'di atas' : 'di bawah' }} rata-rata kelas
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!--end::Stats-->
                    </div>
                    <!--end::Sidebar-->
                </div>
                <!--end::Content-->

            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
</div>
<!--end::Main-->
@endsection
