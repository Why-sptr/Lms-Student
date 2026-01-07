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
                    <div class="mb-6">
                        <h1 class="text-dark fw-bold fs-2x mb-2">Nilai Saya</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">Laporan nilai dan progress pembelajaran</p>
                    </div>
                    <!--end::Header-->

                    <!--begin::Stats Cards-->
                    <div class="row g-5 mb-8">
                        <!--begin::Rata-rata Nilai-->
                        <div class="col-md-4">
                            <div class="card border border-gray-300 h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-50px me-4">
                                            <span class="symbol-label bg-light-warning">
                                                <i class="ki-duotone ki-medal-star fs-2x text-warning">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    <span class="path4"></span>
                                                </i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <span class="text-gray-700 fw-semibold d-block fs-6 mb-1">Rata-rata Nilai</span>
                                            <div class="d-flex align-items-end">
                                                <span
                                                    class="text-dark fw-bold fs-2x me-2">{{ number_format($averageScore, 0) }}</span>
                                            </div>
                                            @php
                                                $avgGrade = 'E';
                                                if ($averageScore >= 85) $avgGrade = 'A';
                                                elseif ($averageScore >= 80) $avgGrade = 'A-';
                                                elseif ($averageScore >= 75) $avgGrade = 'B+';
                                                elseif ($averageScore >= 70) $avgGrade = 'B';
                                                elseif ($averageScore >= 65) $avgGrade = 'B-';
                                                elseif ($averageScore >= 60) $avgGrade = 'C+';
                                                elseif ($averageScore >= 55) $avgGrade = 'C';
                                                elseif ($averageScore >= 50) $avgGrade = 'D';
                                            @endphp
                                            <span class="text-gray-600 fw-semibold fs-6 mb-1">Grade {{ $avgGrade }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Rata-rata Nilai-->

                        <!--begin::Total Tugas-->
                        <div class="col-md-4">
                            <div class="card border border-gray-300 h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-50px me-4">
                                            <span class="symbol-label bg-light-primary">
                                                <i class="ki-duotone ki-medal-star fs-2x text-primary">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    <span class="path4"></span>
                                                </i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <span class="text-gray-700 fw-semibold d-block fs-6 mb-1">Total Tugas</span>
                                            <div class="d-flex align-items-end">
                                                <span class="text-dark fw-bold fs-2x me-2">{{ $totalAssignments }}</span>
                                            </div>
                                            <span class="text-gray-600 fw-semibold fs-6 mb-1">Dinilai</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Total Tugas-->

                        <!--begin::Performa-->
                        <div class="col-md-4">
                            <div class="card border border-gray-300 h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-50px me-4">
                                            <span class="symbol-label bg-light-success">
                                                <i class="ki-duotone ki-chart-line fs-2x text-success">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <span class="text-gray-700 fw-semibold d-block fs-6 mb-1">Performa</span>
                                            <div class="d-flex align-items-end">
                                                <span
                                                    class="text-{{ $performanceClass }} fw-bold fs-2x">{{ $performance }}</span>
                                            </div>
                                            <span class="text-gray-600 fw-semibold fs-7">Status pembelajaran</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Performa-->
                    </div>
                    <!--end::Stats Cards-->

                    <!--begin::Daftar Nilai-->
                    <div class="card">
                        <div class="card-header border-0 pt-6">
                            <div class="card-title">
                                <h3 class="fw-bold text-dark fs-3">Daftar Nilai</h3>
                            </div>
                            <div class="card-toolbar">
                                <div class="d-flex align-items-center">
                                    <select class="form-select form-select-sm border border-gray-300"
                                        style="width: 250px;" id="courseFilter">
                                        <option value="">Semua Mata Kuliah</option>
                                        @foreach($courses as $course)
                                            <option value="{{ $course['id'] }}">{{ $course['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="table-responsive">
                                <table class="table align-middle table-row-dashed fs-6 gy-5">
                                    <thead>
                                        <tr class="text-start text-gray-600 fw-bold fs-7 text-uppercase gs-0">
                                            <th class="min-w-200px">Mata Kuliah</th>
                                            <th class="min-w-180px">Tugas/Kuis</th>
                                            <th class="min-w-120px">Tanggal Dinilai</th>
                                            <th class="min-w-100px">Skor</th>
                                            <th class="min-w-80px">Grade</th>
                                            <th class="min-w-250px">Catatan Pengajar</th>
                                            <th class="text-end min-w-100px">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-gray-700 fw-semibold">
                                        @forelse($grades as $grade)
                                            <tr data-course-id="{{ $grade['course_id'] }}">
                                                <td>
                                                    <div class="d-flex flex-column">
                                                        <span class="text-dark fw-bold fs-6 mb-1">{{ $grade['course'] }}</span>
                                                        <span class="badge badge-light-primary fs-8 fw-semibold">{{ $grade['course_code'] }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="text-gray-800 fw-semibold fs-6">{{ $grade['assignment'] }}</span>
                                                </td>
                                                <td>
                                                    <span class="text-gray-700 fw-semibold">{{ \Carbon\Carbon::parse($grade['date'])->format('d/m/Y') }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex flex-column">
                                                        <span class="text-{{ $grade['percentage'] >= 80 ? 'success' : ($grade['percentage'] >= 70 ? 'primary' : 'warning') }} fw-bold fs-6">
                                                            {{ $grade['score'] }}/{{ $grade['max_score'] }}
                                                        </span>
                                                        <span class="text-gray-600 fw-semibold fs-7">{{ $grade['percentage'] }}%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge badge-{{ in_array($grade['grade'], ['A', 'A-']) ? 'success' : (in_array($grade['grade'], ['B+', 'B', 'B-']) ? 'primary' : 'warning') }} fw-bold fs-7 px-3 py-2">
                                                        {{ $grade['grade'] }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="text-gray-700 fw-semibold d-block" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $grade['feedback'] }}">
                                                        {{ $grade['feedback'] }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('grades.show', $grade['id']) }}" class="btn btn-sm btn-light-primary">
                                                        <i class="ki-duotone ki-eye fs-5">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                            <span class="path3"></span>
                                                        </i>
                                                        Detail
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-10">
                                                    <div class="d-flex flex-column align-items-center">
                                                        <i class="ki-duotone ki-note-2 fs-3x text-gray-400 mb-3">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                            <span class="path3"></span>
                                                            <span class="path4"></span>
                                                        </i>
                                                        <span class="text-gray-600 fw-semibold fs-5">Belum ada nilai yang tersedia</span>
                                                        <span class="text-gray-500 fs-7">Nilai akan muncul setelah tugas Anda dinilai oleh pengajar</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!--end::Daftar Nilai-->

                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Content wrapper-->
    </div>
    <!--end::Main-->

    <script>
        (function() {
            const courseFilter = document.getElementById('courseFilter');
            if (!courseFilter) return;
            
            courseFilter.addEventListener('change', function() {
                const selectedCourseId = this.value;
                const rows = document.querySelectorAll('tbody tr[data-course-id]');
                
                console.log('Selected Course ID:', selectedCourseId);
                console.log('Total rows:', rows.length);
                
                rows.forEach(row => {
                    const rowCourseId = row.getAttribute('data-course-id');
                    console.log('Row Course ID:', rowCourseId);
                    
                    if (!selectedCourseId || rowCourseId === selectedCourseId) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        })();
    </script>
@endsection