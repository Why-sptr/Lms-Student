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
                    <a href="{{ route('assignments.show', $assignment->id) }}" class="text-gray-600 text-hover-primary fw-semibold fs-6">
                        <i class="ki-duotone ki-arrow-left fs-3 me-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Kembali ke Detail Tugas
                    </a>
                </div>
                <!--end::Breadcrumb-->

                <!--begin::Header-->
                <div class="mb-8">
                    <h1 class="text-dark fw-bold fs-2x mb-2">{{ $assignment->title }}</h1>
                    <p class="text-gray-600 fw-semibold fs-6 mb-0">{{ $assignment->courseClass->course->title }}</p>
                </div>
                <!--end::Header-->

                <!--begin::Alert-->
                @if(session('error'))
                <div class="alert alert-danger d-flex align-items-center mb-8">
                    <i class="ki-duotone ki-cross-circle fs-2x text-danger me-4">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    <div class="d-flex flex-column">
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
                @endif
                <!--end::Alert-->

                <!--begin::Form-->
                <form action="{{ route('assignments.submit', $assignment->id) }}" method="POST" id="assignment-form" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row g-6">
                        <!--begin::Questions-->
                        <div class="col-lg-8">
                            @foreach($assignment->questions as $question)
                            <div class="card mb-6">
                                <div class="card-body p-8">
                                    <div class="d-flex align-items-start mb-6">
                                        <span class="badge badge-light-primary me-3 mt-1">{{ $loop->iteration }}</span>
                                        <div class="flex-grow-1">
                                            <h4 class="text-dark fw-bold mb-2">{{ $question->question_text }}</h4>
                                            <small class="text-gray-600">Tipe: {{ $question->question_type === 'MULTIPLE_CHOICE' ? 'Pilihan Ganda' : 'Essay' }}</small>
                                        </div>
                                    </div>

                                    @if($question->question_type === 'MULTIPLE_CHOICE')
                                        <!--begin::Multiple Choice-->
                                        <div class="ms-8">
                                            <div class="form-check-group">
                                                @foreach($question->options as $option)
                                                <div class="form-check form-check-custom form-check-solid mb-4">
                                                    <input class="form-check-input" type="radio" 
                                                           name="question_{{ $question->id }}" 
                                                           value="{{ $option->id }}" 
                                                           id="option_{{ $option->id }}"
                                                           @if($submission)
                                                               @php
                                                                   $answer = $submission->answers()
                                                                       ->where('question_id', $question->id)
                                                                       ->where('option_id', $option->id)
                                                                       ->first();
                                                               @endphp
                                                               {{ $answer ? 'checked' : '' }}
                                                           @endif
                                                           required
                                                    >
                                                    <label class="form-check-label ps-3" for="option_{{ $option->id }}">
                                                        <span class="fw-semibold text-gray-700">{{ $option->option_text }}</span>
                                                    </label>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <!--end::Multiple Choice-->
                                        @error("question_" . $question->id)
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    @else
                                        <!--begin::Essay-->
                                        <div class="ms-8">
                                            <textarea name="question_{{ $question->id }}" 
                                                      class="form-control form-control-solid @error("question_" . $question->id) is-invalid @enderror" 
                                                      rows="6" 
                                                      placeholder="Tulis jawaban Anda di sini..."
                                                      required>@if($submission)@php
                                                        $answer = $submission->answers()
                                                            ->where('question_id', $question->id)
                                                            ->first();
                                                    @endphp{{ $answer->answer_text ?? '' }}@endif</textarea>
                                            @error("question_" . $question->id)
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Essay-->
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <!--end::Questions-->

                        <!--begin::Sidebar-->
                        <div class="col-lg-4">
                            <!--begin::Info Card-->
                            <div class="card mb-6">
                                <div class="card-header border-0 pt-6">
                                    <h3 class="card-title fw-bold text-dark">Informasi Tugas</h3>
                                </div>
                                <div class="card-body">
                                    <div class="mb-4">
                                        <span class="text-gray-600 fw-semibold d-block mb-1">Deadline</span>
                                        <span class="text-dark fw-bold">{{ $assignment->due_date->format('d M Y H:i') }}</span>
                                    </div>
                                    <div class="mb-4">
                                        <span class="text-gray-600 fw-semibold d-block mb-1">Nilai Maksimal</span>
                                        <span class="text-dark fw-bold">{{ $assignment->max_score }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600 fw-semibold d-block mb-1">Jumlah Soal</span>
                                        <span class="text-dark fw-bold">{{ $assignment->questions->count() }}</span>
                                    </div>
                                </div>
                            </div>
                            <!--end::Info Card-->

                            <!--begin::File Upload Card-->
                            @if($assignment->question_type !== 'QUIZ')
                            <div class="card mb-6">
                                <div class="card-header border-0 pt-6">
                                    <h3 class="card-title fw-bold text-dark">
                                        <i class="ki-duotone ki-file-up me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Upload File
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">File Submission (Opsional)</label>
                                        <input type="file" name="submission_file" class="form-control" 
                                               accept=".pdf,.doc,.docx,.txt,.xls,.xlsx,.ppt,.pptx" 
                                               @if($submission && $submission->file_path) disabled @endif>
                                        <small class="text-gray-600 d-block mt-2">
                                            Format yang diterima: PDF, DOC, DOCX, TXT, XLS, XLSX, PPT, PPTX (Max 10MB)
                                        </small>
                                        @if($submission && $submission->file_path)
                                        <div class="mt-3">
                                            <small class="text-success fw-semibold">
                                                <i class="ki-duotone ki-check-circle me-1">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                File sudah diupload
                                            </small>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endif
                            <!--end::File Upload Card-->

                            <!--begin::Status Card-->
                            <div class="card sticky-top">
                                <div class="card-body">
                                    <div class="alert alert-light-info mb-4">
                                        <i class="ki-duotone ki-information-5 fs-2x text-info mb-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                        <p class="text-gray-700 fw-semibold mt-2 mb-0">
                                            @if($submission)
                                                Anda sudah pernah mengerjakan tugas ini. Submit ulang untuk memperbarui jawaban.
                                            @else
                                                Pastikan semua pertanyaan sudah terjawab sebelum submit
                                            @endif
                                        </p>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <a href="{{ route('assignments.show', $assignment->id) }}" class="btn btn-light flex-grow-1">
                                            <i class="ki-duotone ki-arrow-left me-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Batal
                                        </a>
                                        <button type="submit" class="btn btn-success flex-grow-1" form="assignment-form">
                                            <i class="ki-duotone ki-check me-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Kumpulkan
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <!--end::Status Card-->
                        </div>
                        <!--end::Sidebar-->
                    </div>
                </form>
                <!--end::Form-->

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
    $(document).ready(function() {
        // Auto-hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);

        // Form validation
        $('#assignment-form').on('submit', function(e) {
            let isValid = true;

            @foreach($assignment->questions as $question)
                @if($question->question_type === 'MULTIPLE_CHOICE')
                    const radio_{{ $question->id }} = $('input[name="question_{{ $question->id }}"]:checked').length;
                    if (radio_{{ $question->id }} === 0) {
                        isValid = false;
                    }
                @else
                    const text_{{ $question->id }} = $('textarea[name="question_{{ $question->id }}"]').val().trim();
                    if (!text_{{ $question->id }} || text_{{ $question->id }}.length < 10) {
                        isValid = false;
                    }
                @endif
            @endforeach

            if (!isValid) {
                e.preventDefault();
                Swal.fire({
                    title: 'Validasi Gagal',
                    text: 'Pastikan semua pertanyaan sudah dijawab dengan benar',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
            }
        });
    });
</script>
@endpush
