@extends('layouts.master')

@section('content')
<div class="app-main flex-column flex-row-fluid mt-5" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                
                <div class="mb-6">
                    <h1 class="text-dark fw-bold fs-2x mb-2">Dashboard Dosen</h1>
                    <p class="text-gray-600 fw-semibold fs-6 mb-0">Selamat datang, {{ $teacher->name }}</p>
                </div>

                <!-- Statistics Cards -->
                <div class="row g-5 mb-8">
                    <!-- Total Classes -->
                    <div class="col-md-3">
                        <div class="card border border-gray-300 h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="ki-duotone ki-book-open fs-2x text-primary me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                    <h3 class="text-gray-700 fw-semibold fs-6 mb-0">Total Kelas</h3>
                                </div>
                                <div class="d-flex align-items-end mt-4">
                                    <span class="text-dark fw-bold fs-2x">{{ $stats['total_classes'] }}</span>
                                </div>
                                <span class="text-gray-600 fw-semibold fs-7 d-block mt-1">Kelas aktif</span>
                            </div>
                        </div>
                    </div>

                    <!-- Total Students -->
                    <div class="col-md-3">
                        <div class="card border border-gray-300 h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="ki-duotone ki-profile-user fs-2x text-success me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                    <h3 class="text-gray-700 fw-semibold fs-6 mb-0">Total Mahasiswa</h3>
                                </div>
                                <div class="d-flex align-items-end mt-4">
                                    <span class="text-dark fw-bold fs-2x">{{ $stats['total_students'] }}</span>
                                </div>
                                <span class="text-gray-600 fw-semibold fs-7 d-block mt-1">Di semua kelas</span>
                            </div>
                        </div>
                    </div>

                    <!-- Total Assignments -->
                    <div class="col-md-3">
                        <div class="card border border-gray-300 h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="ki-duotone ki-document fs-2x text-info me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <h3 class="text-gray-700 fw-semibold fs-6 mb-0">Total Tugas</h3>
                                </div>
                                <div class="d-flex align-items-end mt-4">
                                    <span class="text-dark fw-bold fs-2x">{{ $stats['total_assignments'] }}</span>
                                </div>
                                <span class="text-gray-600 fw-semibold fs-7 d-block mt-1">Tugas aktif</span>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Submissions -->
                    <div class="col-md-3">
                        <div class="card border border-gray-300 h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="ki-duotone ki-time fs-2x text-warning me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <h3 class="text-gray-700 fw-semibold fs-6 mb-0">Menunggu Penilaian</h3>
                                </div>
                                <div class="d-flex align-items-end mt-4">
                                    <span class="text-dark fw-bold fs-2x">{{ $stats['pending_submissions'] }}</span>
                                </div>
                                <span class="text-gray-600 fw-semibold fs-7 d-block mt-1">Submission perlu dinilai</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-5 mb-8">
                    <!-- Classes List -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title fw-bold text-dark">Kelas Saya</h3>
                                <div class="card-toolbar">
                                    <a href="{{ route('teacher.classes.index') }}" class="btn btn-sm btn-light-primary">
                                        Lihat Semua
                                    </a>
                                </div>
                            </div>
                            <div class="card-body pt-0">
                                @forelse($classesData as $class)
                                <div class="d-flex align-items-center justify-content-between border border-gray-300 rounded p-4 mb-4">
                                    <div class="flex-grow-1">
                                        <a href="{{ route('teacher.classes.show', $class['id']) }}" class="text-dark text-hover-primary fw-bold fs-5 mb-2 d-block">
                                            {{ $class['course_title'] }}
                                        </a>
                                        <div class="d-flex align-items-center text-gray-600 fw-semibold fs-7">
                                            <span class="me-4">{{ $class['title'] }}</span>
                                        </div>
                                        <div class="d-flex gap-4 mt-2">
                                            <span class="badge badge-light-primary">{{ $class['total_assignments'] }} Tugas</span>
                                            <span class="badge badge-light-success">{{ $class['graded_submissions'] }} Dinilai</span>
                                            @if($class['pending_submissions'] > 0)
                                                <span class="badge badge-warning">{{ $class['pending_submissions'] }} Pending</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="text-dark fw-bold fs-4 mb-1">{{ $class['students_count'] }}</div>
                                        <span class="text-gray-600 fw-semibold fs-7">Mahasiswa</span>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-10">
                                    <i class="ki-duotone ki-file fs-5x text-gray-400 mb-5">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <p class="text-gray-600 fs-5">Belum ada kelas</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Recent Submissions -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title fw-bold text-dark">Submission Terbaru</h3>
                            </div>
                            <div class="card-body pt-0">
                                @forelse($recentSubmissions as $submission)
                                <div class="d-flex align-items-start mb-5">
                                    <div class="symbol symbol-35px me-3">
                                        <div class="symbol-label bg-light-primary">
                                            <span class="text-primary fw-bold fs-6">{{ substr($submission['student_name'], 0, 1) }}</span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <a href="#" class="text-dark fw-bold text-hover-primary fs-7 d-block mb-1">{{ $submission['student_name'] }}</a>
                                        <span class="text-gray-600 fw-semibold fs-8 d-block mb-1">{{ $submission['assignment_title'] }}</span>
                                        <div class="d-flex align-items-center">
                                            @if($submission['status'] == 'GRADED')
                                                <span class="badge badge-light-success fs-8">Dinilai: {{ $submission['score'] }}</span>
                                            @elseif($submission['status'] == 'LATE')
                                                <span class="badge badge-light-danger fs-8">Terlambat</span>
                                            @else
                                                <span class="badge badge-light-warning fs-8">Pending</span>
                                            @endif
                                            <span class="text-gray-500 fw-semibold fs-8 ms-2">{{ $submission['submitted_at'] ? $submission['submitted_at']->diffForHumans() : '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-10">
                                    <i class="ki-duotone ki-file fs-3x text-gray-400 mb-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <p class="text-gray-600 fs-7">Belum ada submission</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection