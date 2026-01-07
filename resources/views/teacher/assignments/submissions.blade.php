@extends('layouts.master')

@section('content')
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                
                <!--begin::Breadcrumb-->
                <div class="mb-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb text-gray-600 fw-semibold fs-6 mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('teacher.classes.index') }}" class="text-gray-600 text-hover-primary">Kelas Saya</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('teacher.classes.show', $assignment->course_class_id) }}" class="text-gray-600 text-hover-primary">{{ $assignment->courseClass->title }}</a></li>
                            <li class="breadcrumb-item text-gray-900 active" aria-current="page">Submissions: {{ $assignment->title }}</li>
                        </ol>
                    </nav>
                </div>
                <!--end::Breadcrumb-->

                <!--begin::Assignment Info-->
                <div class="card mb-6">
                    <div class="card-body">
                        <h3 class="fw-bold text-dark mb-3">{{ $assignment->title }}</h3>
                        <p class="text-gray-700 mb-4">{{ $assignment->description }}</p>
                        <div class="row g-4">
                            <div class="col-md-3">
                                <div class="fw-semibold text-gray-600">Tipe Tugas</div>
                                <div class="text-dark fw-bold">{{ ucfirst($assignment->type) }}</div>
                            </div>
                            <div class="col-md-3">
                                <div class="fw-semibold text-gray-600">Due Date</div>
                                <div class="text-dark fw-bold">{{ $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('d M Y H:i') : '-' }}</div>
                            </div>
                            <div class="col-md-3">
                                <div class="fw-semibold text-gray-600">Nilai Maksimal</div>
                                <div class="text-dark fw-bold">{{ $assignment->max_score }}</div>
                            </div>
                            <div class="col-md-3">
                                <div class="fw-semibold text-gray-600">Total Submissions</div>
                                <div class="text-dark fw-bold">{{ $submissions->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Assignment Info-->

                <!--begin::Submissions Table-->
                <div class="card">
                    <div class="card-header border-0 pt-6">
                        <h3 class="card-title fw-bold text-dark">Daftar Pengumpulan</h3>
                    </div>
                    <div class="card-body py-4">
                        <div class="table-responsive">
                            <table class="table table-row-bordered gy-5">
                                <thead>
                                    <tr class="fw-bold fs-6 text-gray-800">
                                        <th>NIM</th>
                                        <th>Nama Mahasiswa</th>
                                        <th>Waktu Submit</th>
                                        <th>Status</th>
                                        <th>Nilai</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($submissions as $submission)
                                    <tr>
                                        <td>{{ $submission['student_nim'] }}</td>
                                        <td class="fw-bold text-dark">{{ $submission['student_name'] }}</td>
                                        <td>{{ $submission['submitted_at'] }}</td>
                                        <td>
                                            @if($submission['status'] == 'graded')
                                                <span class="badge badge-light-success">Dinilai</span>
                                            @elseif($submission['status'] == 'submitted')
                                                <span class="badge badge-light-warning">Menunggu Penilaian</span>
                                            @else
                                                <span class="badge badge-light-secondary">{{ ucfirst($submission['status']) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($submission['score'] !== null)
                                                <span class="badge badge-light-primary fs-7 fw-bold">{{ $submission['score'] }}/{{ $assignment->max_score }}</span>
                                            @else
                                                <span class="text-gray-500">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#gradeModal{{ $submission['id'] }}">
                                                {{ $submission['status'] == 'graded' ? 'Lihat/Edit Nilai' : 'Beri Nilai' }}
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Grade Modal -->
                                    <div class="modal fade" id="gradeModal{{ $submission['id'] }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Beri Nilai - {{ $submission['student_name'] }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="{{ route('teacher.submissions.grade', $submission['id']) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-body">
                                                        @if($submission['attachment'])
                                                        <div class="mb-4">
                                                            <label class="form-label fw-bold">File Lampiran:</label>
                                                            <div>
                                                                <a href="{{ Storage::url($submission['attachment']) }}" target="_blank" class="btn btn-sm btn-light-primary">
                                                                    <i class="ki-duotone ki-file fs-3"></i>
                                                                    Lihat File
                                                                </a>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        
                                                        <div class="mb-4">
                                                            <label class="form-label required">Nilai (Maks: {{ $assignment->max_score }})</label>
                                                            <input type="number" name="score" class="form-control" min="0" max="{{ $assignment->max_score }}" value="{{ $submission['score'] }}" required>
                                                        </div>
                                                        
                                                        <div class="mb-4">
                                                            <label class="form-label">Feedback</label>
                                                            <textarea name="feedback" class="form-control" rows="4"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary">Simpan Nilai</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-10">
                                            <i class="ki-duotone ki-information-5 fs-5x text-gray-400 mb-3">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                            </i>
                                            <p class="text-gray-600 fs-6 mb-0">Belum ada mahasiswa yang mengumpulkan</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!--end::Submissions Table-->

            </div>
        </div>
    </div>
</div>
@endsection
