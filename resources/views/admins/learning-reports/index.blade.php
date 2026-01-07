@extends('layouts.master')

@section('title', 'Laporan Belajar Mahasiswa')

@section('content')
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                        Laporan Belajar Mahasiswa</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-500 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Laporan Belajar</li>
                    </ul>
                </div>
            </div>
        </div>

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-fluid">
                
                {{-- Filter Card --}}
                <div class="card mb-5">
                    <div class="card-header border-0 pt-6">
                        <div class="card-title">
                            <i class="ki-duotone ki-filter fs-2 me-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <h3 class="fw-bold m-0">Filter Laporan</h3>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <form method="GET" action="{{ route('admin.learning-reports.index') }}" class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Mahasiswa</label>
                                <select name="student_id" class="form-select" data-control="select2" data-placeholder="Semua Mahasiswa">
                                    <option value="">Semua Mahasiswa</option>
                                    @foreach($allStudents as $s)
                                        <option value="{{ $s->id }}" {{ $studentId == $s->id ? 'selected' : '' }}>
                                            {{ $s->nim }} - {{ $s->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Mata Kuliah</label>
                                <select name="course_id" id="courseFilter" class="form-select" data-control="select2" data-placeholder="Semua Mata Kuliah">
                                    <option value="">Semua Mata Kuliah</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}" {{ $courseId == $course->id ? 'selected' : '' }}>
                                            {{ $course->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Kelas</label>
                                <select name="class_id" class="form-select" data-control="select2" data-placeholder="Semua Kelas">
                                    <option value="">Semua Kelas</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}" {{ $classId == $class->id ? 'selected' : '' }}>
                                            {{ $class->title }} - {{ $class->course->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Periode</label>
                                <div class="input-group">
                                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}" placeholder="Dari">
                                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}" placeholder="Sampai">
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ki-duotone ki-magnifier fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Filter
                                </button>
                                <a href="{{ route('admin.learning-reports.index') }}" class="btn btn-light">
                                    <i class="ki-duotone ki-arrows-circle fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Students Report Card --}}
                <div class="card">
                    <div class="card-header border-0 pt-6">
                        <div class="card-title">
                            <h3 class="fw-bold text-dark fs-3">Daftar Mahasiswa</h3>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table align-middle table-row-dashed fs-6 gy-5">
                                <thead>
                                    <tr class="text-start text-gray-600 fw-bold fs-7 text-uppercase gs-0">
                                        <th class="min-w-200px">Mahasiswa</th>
                                        <th class="min-w-100px text-center">Total Kursus</th>
                                        <th class="min-w-100px text-center">Total Tugas</th>
                                        <th class="min-w-100px text-center">Selesai</th>
                                        <th class="min-w-100px text-center">Pending</th>
                                        <th class="min-w-120px text-center">Tingkat Selesai</th>
                                        <th class="min-w-100px text-center">Rata-rata</th>
                                        <th class="text-end min-w-100px">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700 fw-semibold">
                                    @forelse($students as $student)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-40px me-3">
                                                        <div class="symbol-label bg-light-primary text-primary fw-bold fs-6">
                                                            {{ strtoupper(substr($student->name, 0, 1)) }}
                                                        </div>
                                                    </div>
                                                    <div class="d-flex flex-column">
                                                        <span class="text-dark fw-bold fs-6 mb-1">{{ $student->name }}</span>
                                                        <span class="text-gray-600 fw-semibold fs-7">{{ $student->nim }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-light-info fw-bold fs-7">{{ $student->total_courses }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-light-primary fw-bold fs-7">{{ $student->total_assignments }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-light-success fw-bold fs-7">{{ $student->completed_assignments }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-light-warning fw-bold fs-7">{{ $student->pending_assignments }}</span>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex flex-column align-items-center">
                                                    <span class="text-gray-800 fw-bold fs-6 mb-1">{{ number_format($student->completion_rate, 1) }}%</span>
                                                    <div class="progress w-100px h-6px">
                                                        <div class="progress-bar 
                                                            @if($student->completion_rate >= 75) bg-success
                                                            @elseif($student->completion_rate >= 50) bg-warning
                                                            @else bg-danger
                                                            @endif" 
                                                            role="progressbar" 
                                                            style="width: {{ $student->completion_rate }}%" 
                                                            aria-valuenow="{{ $student->completion_rate }}" 
                                                            aria-valuemin="0" 
                                                            aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                @php
                                                    $gradeClass = 'badge-light-secondary';
                                                    if ($student->average_score >= 85) $gradeClass = 'badge-success';
                                                    elseif ($student->average_score >= 70) $gradeClass = 'badge-primary';
                                                    elseif ($student->average_score >= 60) $gradeClass = 'badge-warning';
                                                    elseif ($student->average_score > 0) $gradeClass = 'badge-danger';
                                                @endphp
                                                <span class="badge {{ $gradeClass }} fw-bold fs-6 px-3 py-2">
                                                    {{ $student->average_score > 0 ? number_format($student->average_score, 1) : '-' }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.learning-reports.show', $student->id) }}" 
                                                   class="btn btn-sm btn-light-primary">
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
                                            <td colspan="8" class="text-center py-10">
                                                <div class="d-flex flex-column align-items-center">
                                                    <i class="ki-duotone ki-information-5 fs-5x text-gray-400 mb-3">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                        <span class="path3"></span>
                                                    </i>
                                                    <p class="text-gray-600 fs-5 mb-0">Tidak ada data mahasiswa</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        <div class="d-flex justify-content-between align-items-center mt-5">
                            <div class="text-gray-600 fw-semibold">
                                Menampilkan {{ $students->firstItem() ?? 0 }} - {{ $students->lastItem() ?? 0 }} dari {{ $students->total() }} mahasiswa
                            </div>
                            {{ $students->links() }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Auto reload classes when course is selected
    document.getElementById('courseFilter')?.addEventListener('change', function() {
        if (this.value) {
            this.form.submit();
        }
    });
</script>
@endpush
