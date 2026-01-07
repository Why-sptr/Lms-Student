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
                <!--begin::Dashboard Header-->
                <div class="d-flex justify-content-between align-items-center mb-6">
                    <div>
                        <h1 class="text-dark fw-bold fs-2x mb-2">Dashboard Mahasiswa</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">Selamat datang kembali, {{ $currentUser->name }}! 👋</p>
                    </div>
                    <div class="d-flex align-items-center bg-light rounded px-4 py-2">
                        <i class="ki-duotone ki-calendar fs-2 me-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <div class="d-flex flex-column">
                            <span class="text-dark fw-bold fs-6">Semester Ganjil</span>
                            <span class="text-gray-600 fs-7">{{ date('Y') }}/{{ date('Y') + 1 }}</span>
                        </div>
                    </div>
                </div>
                <!--end::Dashboard Header-->

                <!--begin::Alert-->
                <div class="alert bg-light-warning border border-warning d-flex align-items-center p-5 mb-8">
                    <i class="ki-duotone ki-rocket fs-2hx text-warning me-4">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    <div class="d-flex flex-column">
                        <h4 class="fw-bold text-dark mb-1">Semangat Belajar! 🚀</h4>
                        <span class="text-gray-700">Kamu memiliki {{ $totalCourses }} mata kuliah aktif semester ini. @if($pendingAssignments > 0) Ada {{ $pendingAssignments }} tugas yang belum dikerjakan. @endif Jangan lupa untuk mengikuti perkuliahan dengan baik.</span>
                    </div>
                </div>
                <!--end::Alert-->

                <!--begin::Stats Cards-->
                <div class="row g-5 mb-8">
                    <!--begin::Col (Mata Kuliah)-->
                    <div class="col-md-4">
                        <div class="card border border-gray-300 h-100">
                            <div class="card-body d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="ki-duotone ki-book-open fs-2x text-dark me-3">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                            <span class="path4"></span>
                                        </i>
                                        <h3 class="text-gray-700 fw-semibold fs-6 mb-0">Mata Kuliah</h3>
                                    </div>
                                    <div class="d-flex align-items-end mt-4">
                                        <span class="text-dark fw-bold fs-2x">{{ $totalCourses }}</span>
                                    </div>
                                    <span class="text-gray-600 fw-semibold fs-7 d-block mt-1">Semester ini</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Col-->

                    <!--begin::Col (Rata-rata Nilai)-->
                    <div class="col-md-4">
                        <div class="card border border-gray-300 h-100">
                            <div class="card-body d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="ki-duotone ki-medal-star fs-2x text-dark me-3">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                            <span class="path4"></span>
                                        </i>
                                        <h3 class="text-gray-700 fw-semibold fs-6 mb-0">Rata-rata Nilai</h3>
                                    </div>
                                    <div class="d-flex align-items-end mt-4">
                                        <span class="text-dark fw-bold fs-2x">{{ number_format($averageScore, 0) }}</span>
                                    </div>
                                    <span class="text-gray-600 fw-semibold fs-7 d-block mt-1">Dari semua tugas</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Col-->

                    <!--begin::Col (Tugas Aktif)-->
                    <div class="col-md-4">
                        <div class="card border border-gray-300 h-100">
                            <div class="card-body d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="ki-duotone ki-timer fs-2x text-dark me-3">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                        <h3 class="text-gray-700 fw-semibold fs-6 mb-0">Tugas Aktif</h3>
                                    </div>
                                    <div class="d-flex align-items-end mt-4">
                                        <span class="text-dark fw-bold fs-2x">{{ $pendingAssignments }}</span>
                                    </div>
                                    <span class="text-gray-600 fw-semibold fs-7 d-block mt-1">Belum dikerjakan</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Col-->
                </div>
                <!--end::Stats Cards-->

                <!--begin::Content Row-->
                <div class="row g-5">
                    <!--begin::Col (Progress Mata Kuliah)-->
                    <div class="col-lg-6">
                        <div class="card h-100">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title">
                                    <span class="card-label fw-bold text-dark fs-4">Progress Mata Kuliah</span>
                                </h3>
                            </div>
                            <div class="card-body pt-3">
                                @forelse($courseProgress as $course)
                                    @php
                                        $badgeClass = 'success';
                                        $progressClass = 'success';
                                        if ($course['progress'] < 50) {
                                            $badgeClass = 'danger';
                                            $progressClass = 'danger';
                                        } elseif ($course['progress'] < 75) {
                                            $badgeClass = 'warning';
                                            $progressClass = 'warning';
                                        }
                                    @endphp
                                    <!--begin::Item-->
                                    <div class="mb-{{ $loop->last ? '0' : '8' }}">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div>
                                                <a href="{{ route('courses.show', $course['id']) }}" class="text-dark fw-bold text-hover-primary fs-6 mb-1">{{ $course['title'] }}</a>
                                                <span class="text-gray-600 fw-semibold d-block fs-7">{{ strtoupper($course['slug']) }}</span>
                                            </div>
                                            <span class="badge badge-light-{{ $badgeClass }} fw-bold fs-7">{{ $course['progress'] }}%</span>
                                        </div>
                                        <div class="progress h-6px bg-light-{{ $progressClass }}">
                                            <div class="progress-bar bg-{{ $progressClass }}" role="progressbar" style="width: {{ $course['progress'] }}%" aria-valuenow="{{ $course['progress'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                    <!--end::Item-->
                                @empty
                                    <div class="text-center py-10">
                                        <i class="ki-duotone ki-book-open fs-3x text-gray-400 mb-3">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                            <span class="path4"></span>
                                        </i>
                                        <p class="text-gray-600 fw-semibold fs-6 mb-0">Belum ada mata kuliah yang diambil</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <!--end::Col-->

                    <!--begin::Col (Nilai Terbaru)-->
                    <div class="col-lg-6">
                        <div class="card h-100">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title">
                                    <span class="card-label fw-bold text-dark fs-4">Nilai Terbaru</span>
                                </h3>
                            </div>
                            <div class="card-body pt-3">
                                @forelse($recentGrades as $grade)
                                    <!--begin::Item-->
                                    <div class="d-flex align-items-center mb-{{ $loop->last ? '0' : '7' }}">
                                        <div class="flex-grow-1">
                                            <a href="{{ route('grades.show', $grade['id']) }}" class="text-dark text-hover-primary fw-bold fs-6 mb-1">{{ $grade['assignment_title'] }}</a>
                                            <span class="text-gray-600 d-block fw-semibold fs-7">{{ $grade['course_title'] }}</span>
                                        </div>
                                        <div class="text-end">
                                            <span class="text-dark fw-bold d-block fs-6">{{ $grade['score'] }}/{{ $grade['max_score'] }}</span>
                                            <span class="badge badge-light-{{ $grade['percentage'] >= 80 ? 'success' : ($grade['percentage'] >= 70 ? 'primary' : 'warning') }} fw-semibold fs-7">{{ $grade['percentage'] }}%</span>
                                        </div>
                                    </div>
                                    <!--end::Item-->
                                @empty
                                    <div class="text-center py-10">
                                        <i class="ki-duotone ki-medal-star fs-3x text-gray-400 mb-3">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                            <span class="path4"></span>
                                        </i>
                                        <p class="text-gray-600 fw-semibold fs-6 mb-0">Belum ada nilai yang tersedia</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <!--end::Col-->
                </div>
                <!--end::Content Row-->

                <!--begin::Panduan Cepat-->
                <div class="mt-8">
                    <h3 class="text-dark fw-bold fs-3 mb-5">Panduan Cepat</h3>
                    
                    <div class="row g-5">
                        <!--begin::Mata Kuliah Saya-->
                        <div class="col-lg-6">
                            <div class="card border border-gray-300 h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-start mb-4">
                                        <div class="symbol symbol-50px me-4">
                                            <span class="symbol-label bg-light">
                                                <i class="ki-duotone ki-book-open fs-2x text-dark">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    <span class="path4"></span>
                                                </i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <a href="{{ route('courses.index') }}" class="text-dark text-hover-primary fw-bold fs-5 mb-2">Mata Kuliah Saya</a>
                                            <p class="text-gray-600 fw-semibold fs-7 mb-3">Lihat semua mata kuliah yang kamu ambil semester ini dengan progress belajar</p>
                                            <span class="badge badge-light fw-bold fs-8">{{ $totalCourses }} Mata Kuliah</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Mata Kuliah Saya-->

                        <!--begin::Tugas & Kuis-->
                        <div class="col-lg-6">
                            <div class="card border border-gray-300 h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-start mb-4">
                                        <div class="symbol symbol-50px me-4">
                                            <span class="symbol-label bg-light">
                                                <i class="ki-duotone ki-document fs-2x text-dark">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <a href="{{ route('assignments.index') }}" class="text-dark text-hover-primary fw-bold fs-5 mb-2">Tugas & Kuis</a>
                                            <p class="text-gray-600 fw-semibold fs-7 mb-3">Kerjakan tugas dan kuis yang sudah diberikan oleh dosen</p>
                                            <span class="badge badge-{{ $pendingAssignments > 0 ? 'light-danger' : 'light-success' }} fw-bold fs-8">{{ $pendingAssignments }} Belum Dikerjakan</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Tugas & Kuis-->

                        <!--begin::Nilai Saya-->
                        <div class="col-lg-6">
                            <div class="card border border-gray-300 h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-start mb-4">
                                        <div class="symbol symbol-50px me-4">
                                            <span class="symbol-label bg-light">
                                                <i class="ki-duotone ki-medal-star fs-2x text-dark">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    <span class="path4"></span>
                                                </i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <a href="{{ route('grades.index') }}" class="text-dark text-hover-primary fw-bold fs-5 mb-2">Nilai Saya</a>
                                            <p class="text-gray-600 fw-semibold fs-7 mb-3">Pantau nilai dan progress belajar kamu di semua mata kuliah</p>
                                            <span class="badge badge-light fw-bold fs-8">Rata-rata {{ number_format($averageScore, 0) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Nilai Saya-->

                        <!--begin::Sertifikat-->
                        <div class="col-lg-6">
                            <div class="card border border-gray-300 h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-start mb-4">
                                        <div class="symbol symbol-50px me-4">
                                            <span class="symbol-label bg-light">
                                                <i class="ki-duotone ki-award fs-2x text-dark">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <span class="text-dark fw-bold fs-5 mb-2 d-block">Sertifikat</span>
                                            <p class="text-gray-600 fw-semibold fs-7 mb-3">Koleksi sertifikat prestasi dan penyelesaian mata kuliah</p>
                                            <span class="badge badge-light fw-bold fs-8">{{ $totalCertificates }} Sertifikat</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Sertifikat-->
                    </div>
                </div>
                <!--end::Panduan Cepat-->

            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
</div>
<!--end::Main-->
@endsection
