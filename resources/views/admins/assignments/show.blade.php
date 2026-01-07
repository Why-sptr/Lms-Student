@extends('layouts.master')

@section('content')
<div class="app-main flex-column flex-row-fluid mt-5" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                
                <div class="d-flex justify-content-between align-items-center mb-8">
                    <div>
                        <h1 class="text-dark fw-bold fs-2x mb-2">Detail Tugas</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">{{ $assignment->title }}</p>
                    </div>
                    <a href="{{ route('admin.assignments.index') }}" class="btn btn-light-primary fw-bold">
                        <i class="ki-duotone ki-arrow-left fs-2"><span class="path1"></span><span class="path2"></span></i>
                        Kembali
                    </a>
                </div>

                <div class="row g-5">
                    <div class="col-md-8">
                        <div class="card mb-5">
                            <div class="card-header">
                                <h3 class="card-title">Informasi Tugas</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-5">
                                    <label class="fw-bold text-gray-700 mb-2">Kelas:</label>
                                    <div class="text-gray-800">{{ optional($assignment->courseClass->course)->title ?? '-' }} - {{ optional($assignment->courseClass)->title ?? '-' }}</div>
                                </div>
                                <div class="mb-5">
                                    <label class="fw-bold text-gray-700 mb-2">Deskripsi:</label>
                                    <div class="text-gray-800">{{ $assignment->description ?? '-' }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-5">
                                        <label class="fw-bold text-gray-700 mb-2">Tipe:</label>
                                        <div>
                                            @if($assignment->question_type == 'ASSIGNMENT')
                                                <span class="badge badge-light-primary">Assignment</span>
                                            @elseif($assignment->question_type == 'QUIZ')
                                                <span class="badge badge-light-warning">Quiz</span>
                                            @else
                                                <span class="badge badge-light-danger">Exam</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-5">
                                        <label class="fw-bold text-gray-700 mb-2">Skor Maksimal:</label>
                                        <div class="text-gray-800">{{ $assignment->max_score }}</div>
                                    </div>
                                </div>
                                <div class="mb-5">
                                    <label class="fw-bold text-gray-700 mb-2">Deadline:</label>
                                    <div class="text-gray-800">{{ $assignment->due_date ? $assignment->due_date->format('d F Y, H:i') : '-' }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Daftar Soal</h3>
                                <div class="card-toolbar">
                                    @if($assignment->question_type === 'QUIZ' || $assignment->question_type === 'EXAM')
                                        <a href="{{ route('admin.assignments.questions.index', $assignment->id) }}" class="btn btn-sm btn-primary">
                                            <i class="ki-duotone ki-plus fs-2"></i>
                                            Kelola Soal
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <div class="card-body">
                                @if($assignment->question_type !== 'QUIZ' && $assignment->question_type !== 'EXAM')
                                    <div class="alert alert-info">
                                        Tipe "{{ $assignment->question_type }}" tidak memerlukan soal pilihan ganda.
                                    </div>
                                @else
                                    @forelse($assignment->questions as $index => $question)
                                        <div class="border border-gray-300 border-dashed rounded p-4 mb-4">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold text-gray-800 mb-2">{{ $index + 1 }}. {{ $question->question_text }}</div>
                                                    <span class="badge badge-light-info">{{ $question->question_type }}</span>
                                                </div>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('admin.assignments.questions.edit', [$assignment->id, $question->id]) }}" class="btn btn-icon btn-sm btn-light-primary"><i class="ki-duotone ki-pencil fs-2"></i></a>
                                                    <form action="{{ route('admin.assignments.questions.destroy', [$assignment->id, $question->id]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus soal ini?');">
                                                        @csrf @method('DELETE')
                                                        <button class="btn btn-icon btn-sm btn-light-danger"><i class="ki-duotone ki-trash fs-2"></i></button>
                                                    </form>
                                                </div>
                                            </div>
                                            @if($question->options->count() > 0)
                                                <div class="mt-3">
                                                    @foreach($question->options as $option)
                                                        <div class="form-check mb-2">
                                                            <input class="form-check-input" type="radio" disabled {{ $option->is_correct ? 'checked' : '' }}>
                                                            <label class="form-check-label">{{ $option->option_text }} {{ $option->is_correct ? '✓ Benar' : '' }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="text-center text-gray-600 py-10">Belum ada soal ditambahkan. <a href="{{ route('admin.assignments.questions.create', $assignment->id) }}">Tambah soal</a></div>
                                    @endforelse
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Statistik Pengumpulan</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-5">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-gray-700">Total Siswa:</span>
                                        <span class="fw-bold text-gray-800">{{ $assignment->courseClass->enrollments->count() ?? 0 }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-gray-700">Sudah Mengumpulkan:</span>
                                        <span class="fw-bold text-success">{{ $assignment->submissions->count() }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-gray-700">Belum Mengumpulkan:</span>
                                        <span class="fw-bold text-danger">{{ ($assignment->courseClass->enrollments->count() ?? 0) - $assignment->submissions->count() }}</span>
                                    </div>
                                </div>
                                <div class="separator separator-dashed my-5"></div>
                                <div>
                                    <a href="#" class="btn btn-sm btn-light-primary w-100 mb-2">
                                        <i class="ki-duotone ki-file-down fs-2"><span class="path1"></span><span class="path2"></span></i>
                                        Export Nilai
                                    </a>
                                    <a href="{{ route('admin.assignments.edit', $assignment->id) }}" class="btn btn-sm btn-light-warning w-100">
                                        <i class="ki-duotone ki-pencil fs-2"><span class="path1"></span><span class="path2"></span></i>
                                        Edit Tugas
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Daftar Pengumpulan Siswa --}}
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Daftar Pengumpulan Siswa</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3">
                                        <thead>
                                            <tr class="fw-bold text-muted">
                                                <th class="min-w-50px">No</th>
                                                <th class="min-w-200px">Nama Siswa</th>
                                                <th class="min-w-150px">Waktu Pengumpulan</th>
                                                <th class="min-w-100px">Status</th>
                                                <th class="min-w-100px">Nilai</th>
                                                <th class="min-w-150px">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($assignment->submissions as $index => $submission)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="symbol symbol-35px me-3">
                                                                <div class="symbol-label bg-light-primary">
                                                                    <span class="text-primary fw-bold">{{ substr($submission->student->name ?? 'N', 0, 1) }}</span>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <span class="text-gray-800 fw-bold d-block">{{ $submission->student->name ?? 'N/A' }}</span>
                                                                <span class="text-muted fw-semibold d-block fs-7">{{ $submission->student->email ?? '-' }}</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="text-gray-800">{{ $submission->submitted_at ? $submission->submitted_at->format('d M Y, H:i') : '-' }}</span>
                                                    </td>
                                                    <td>
                                                        @if($submission->status == 'GRADED')
                                                            <span class="badge badge-light-success">Dinilai</span>
                                                        @elseif($submission->status == 'LATE')
                                                            <span class="badge badge-light-warning">Terlambat</span>
                                                        @else
                                                            <span class="badge badge-light-info">Dikumpulkan</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($submission->score !== null)
                                                            <span class="badge badge-light-primary fs-6">{{ $submission->score }}/{{ $assignment->max_score }}</span>
                                                        @else
                                                            <span class="text-muted">Belum dinilai</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-light-primary" data-bs-toggle="modal" data-bs-target="#gradeModal{{ $submission->id }}">
                                                            <i class="ki-duotone ki-pencil fs-5"></i>
                                                            {{ $submission->score !== null ? 'Edit Nilai' : 'Beri Nilai' }}
                                                        </button>
                                                        @if($submission->file_path)
                                                            <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="btn btn-sm btn-light-info">
                                                                <i class="ki-duotone ki-file-down fs-5"></i>
                                                                Lihat File
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>

                                                {{-- Modal untuk memberikan nilai --}}
                                                <div class="modal fade" id="gradeModal{{ $submission->id }}" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <form action="{{ route('admin.assignments.submissions.grade', [$assignment->id, $submission->id]) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-header">
                                                                    <h3 class="modal-title">Beri Nilai - {{ $submission->student->name ?? 'N/A' }}</h3>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="mb-5">
                                                                        <label class="form-label fw-bold">Nilai (Maksimal: {{ $assignment->max_score }})</label>
                                                                        <input type="number" name="score" class="form-control" min="0" max="{{ $assignment->max_score }}" value="{{ $submission->score ?? '' }}" required>
                                                                    </div>
                                                                    <div class="mb-5">
                                                                        <label class="form-label fw-bold">Feedback (Opsional)</label>
                                                                        <textarea name="feedback" class="form-control" rows="4">{{ $submission->feedback ?? '' }}</textarea>
                                                                    </div>
                                                                    
                                                                    @if($assignment->question_type !== 'ASSIGNMENT')
                                                                        <div class="mb-5">
                                                                            <label class="fw-bold text-gray-700 mb-3">Jawaban Siswa:</label>
                                                                            @foreach($submission->answers as $answer)
                                                                                @php
                                                                                    $question = $answer->question;
                                                                                    $selectedOption = $answer->option;
                                                                                @endphp
                                                                                <div class="border border-gray-300 rounded p-3 mb-3">
                                                                                    <div class="fw-semibold mb-2">{{ $question->question_text ?? 'N/A' }}</div>
                                                                                    <div class="text-muted mb-2">
                                                                                        Jawaban: 
                                                                                        @if($selectedOption)
                                                                                            {{ $selectedOption->option_text }}
                                                                                            @if($selectedOption->is_correct)
                                                                                                <span class="badge badge-light-success ms-2">✓ Benar</span>
                                                                                            @else
                                                                                                <span class="badge badge-light-danger ms-2">✗ Salah</span>
                                                                                            @endif
                                                                                        @else
                                                                                            <span class="text-danger">Tidak dijawab</span>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    @endif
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
                                                        <div class="text-gray-600 fs-5">Belum ada siswa yang mengumpulkan tugas ini</div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
