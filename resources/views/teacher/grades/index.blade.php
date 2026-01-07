@extends('layouts.master')

@section('content')
<div class="app-main flex-column flex-row-fluid mt-5" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="d-flex justify-content-between align-items-center mb-8">
                    <div>
                        <h1 class="text-dark fw-bold fs-2x mb-2">Nilai Mahasiswa</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">Monitor nilai dan progress mahasiswa</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header border-0 pt-6">
                        <div class="card-title"><h3 class="fw-bold m-0">Daftar Nilai Mahasiswa</h3></div>
                    </div>
                    <div class="card-body py-4">
                        <form method="GET" action="{{ route('teacher.grades.index') }}" class="mb-6">
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <select name="student_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Semua Mahasiswa">
                                        <option value="">Semua Mahasiswa</option>
                                        @foreach($allStudents as $s)
                                            <option value="{{ $s->id }}" {{ request('student_id') == $s->id ? 'selected' : '' }}>
                                                {{ $s->nim }} - {{ $s->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <select name="class_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Semua Kelas">
                                        <option value="">Semua Kelas</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                                {{ $class->course->title ?? '-' }} - {{ $class->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                                <thead>
                                    <tr class="fw-bold text-muted">
                                        <th class="min-w-200px">Mahasiswa</th>
                                        <th class="min-w-100px text-center">Kelas</th>
                                        <th class="min-w-100px text-center">Total Tugas</th>
                                        <th class="min-w-100px text-center">Selesai</th>
                                        <th class="min-w-100px text-center">Pending</th>
                                        <th class="min-w-100px text-center">Rata-rata</th>
                                        <th class="min-w-100px text-center">Progress</th>
                                        <th class="min-w-80px text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($students as $student)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-45px me-3">
                                                    <div class="symbol-label bg-light-primary">
                                                        <span class="text-primary fw-bold fs-4">{{ substr($student->name, 0, 1) }}</span>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start flex-column">
                                                    <a href="{{ route('teacher.grades.show', $student->id) }}" class="text-dark fw-bold text-hover-primary fs-6">{{ $student->name }}</a>
                                                    <span class="text-muted fw-semibold d-block fs-7">{{ $student->nim }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-light-info">{{ $student->total_classes }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-gray-800 fw-bold d-block fs-6">{{ $student->total_assignments }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-success">{{ $student->completed_assignments }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-warning">{{ $student->pending_assignments }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-dark fw-bold fs-6">{{ number_format($student->average_score, 1) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex flex-column w-100 me-2">
                                                <div class="d-flex flex-stack mb-2">
                                                    <span class="text-muted me-2 fs-7 fw-semibold">{{ number_format($student->completion_rate, 1) }}%</span>
                                                </div>
                                                <div class="progress h-6px w-100">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $student->completion_rate }}%" aria-valuenow="{{ $student->completion_rate }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('teacher.grades.show', $student->id) }}" class="btn btn-icon btn-light btn-active-light-primary btn-sm" title="Detail">
                                                <i class="ki-duotone ki-eye fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-10">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="ki-duotone ki-file fs-5x text-gray-400 mb-5">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <span class="text-gray-600 fs-4">Tidak ada data mahasiswa</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($students->hasPages())
                        <div class="d-flex justify-content-between align-items-center flex-wrap pt-6">
                            <div class="fs-6 fw-semibold text-gray-700">Menampilkan {{ $students->firstItem() }} sampai {{ $students->lastItem() }} dari {{ $students->total() }} mahasiswa</div>
                            {{ $students->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function(){
        $('[data-control="select2"]').select2({ allowClear:true, placeholder: function(){ return $(this).data('placeholder'); } });
    });
</script>
@endpush
