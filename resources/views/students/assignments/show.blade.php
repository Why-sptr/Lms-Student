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
                    <a href="{{ route('assignments.index') }}" class="text-gray-600 text-hover-primary fw-semibold fs-6">
                        <i class="ki-duotone ki-arrow-left fs-3 me-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Kembali ke Tugas & Kuis
                    </a>
                </div>
                <!--end::Breadcrumb-->

                <!--begin::Assignment Header-->
                <div class="card mb-8">
                    <div class="card-body p-8">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge badge-light-{{ $assignment->question_type === 'ASSIGNMENT' ? 'primary' : ($assignment->question_type === 'QUIZ' ? 'warning' : 'danger') }} me-2 fw-bold fs-6">
                                        @if($assignment->question_type === 'ASSIGNMENT')
                                            Tugas
                                        @elseif($assignment->question_type === 'QUIZ')
                                            Kuis
                                        @else
                                            Ujian
                                        @endif
                                    </span>
                                    @if($isSubmitted)
                                        @php
                                            $actuallyLate = $assignment->due_date && $submission->submitted_at > $assignment->due_date;
                                        @endphp
                                        @if($submission->status === 'GRADED')
                                            <span class="badge badge-light-success fw-bold fs-6">Dinilai: {{ $submission->score }}</span>
                                        @elseif($actuallyLate)
                                            <span class="badge badge-light-danger fw-bold fs-6">Terlambat Dikumpulkan</span>
                                        @else
                                            <span class="badge badge-light-info fw-bold fs-6">Dikumpulkan</span>
                                        @endif
                                    @else
                                        @if($assignment->due_date && now() > $assignment->due_date)
                                            <span class="badge badge-light-danger fw-bold fs-6">Lewat Deadline</span>
                                        @else
                                            <span class="badge badge-light-warning fw-bold fs-6">Belum Dikumpulkan</span>
                                        @endif
                                    @endif
                                </div>
                                <h1 class="text-dark fw-bold fs-2x mb-3">{{ $assignment->title }}</h1>
                                <p class="text-gray-600 fw-semibold fs-6 mb-0">{{ $assignment->courseClass->course->title }}</p>
                            </div>
                        </div>

                        <div class="separator my-6"></div>

                        <div class="row g-6">
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <i class="ki-duotone ki-calendar fs-2x text-gray-600 me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <div>
                                        <span class="text-gray-600 fw-semibold d-block fs-7">Deadline</span>
                                        <span class="text-dark fw-bold fs-5">{{ $assignment->due_date->format('d M Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <i class="ki-duotone ki-time fs-2x text-{{ now() > $assignment->due_date ? 'danger' : 'gray-600' }} me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <div>
                                        <span class="text-gray-600 fw-semibold d-block fs-7">Status</span>
                                        <span class="text-{{ now() > $assignment->due_date ? 'danger' : 'dark' }} fw-bold fs-5">
                                            @if(now() > $assignment->due_date)
                                                Lewat Deadline
                                            @else
                                                {{ now()->diffInDays($assignment->due_date) }} hari tersisa
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <i class="ki-duotone ki-award fs-2x text-gray-600 me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                    <div>
                                        <span class="text-gray-600 fw-semibold d-block fs-7">Nilai Maksimal</span>
                                        <span class="text-dark fw-bold fs-5">{{ $assignment->max_score }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Assignment Header-->

                <!--begin::Content-->
                <div class="row g-6">
                    <!--begin::Main Content-->
                    <div class="col-lg-8">
                        <!--begin::Description-->
                        @if($assignment->description)
                        <div class="card mb-6">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title fw-bold text-dark fs-3">Deskripsi</h3>
                            </div>
                            <div class="card-body">
                                <p class="text-gray-700 fs-6 mb-0">{{ $assignment->description }}</p>
                            </div>
                        </div>
                        @endif
                        <!--end::Description-->

                        <!--begin::Questions-->
                        @if($assignment->questions->count() > 0)
                        <div class="card">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title fw-bold text-dark fs-3">
                                    <i class="ki-duotone ki-notepad me-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Pertanyaan ({{ $assignment->questions->count() }})
                                </h3>
                            </div>
                            <div class="card-body py-4">
                                @foreach($assignment->questions as $question)
                                <div class="mb-6 pb-6 border-bottom">
                                    <div class="d-flex align-items-start mb-4">
                                        <span class="badge badge-light-primary me-3 mt-1">{{ $loop->iteration }}</span>
                                        <div class="flex-grow-1">
                                            <h5 class="text-dark fw-bold mb-2">{{ $question->question_text }}</h5>
                                            <p class="text-gray-600 fs-8 mb-0">Tipe: <span class="fw-bold">{{ $question->question_type }}</span></p>
                                        </div>
                                    </div>

                                    @if($question->question_type === 'MULTIPLE_CHOICE')
                                    <div class="ms-8">
                                        @foreach($question->options as $option)
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="radio" disabled 
                                                   id="option_{{ $option->id }}"
                                                   @if($submission)
                                                       @php
                                                           $studentAnswer = $submission->answers()
                                                               ->where('question_id', $question->id)
                                                               ->where('option_id', $option->id)
                                                               ->first();
                                                       @endphp
                                                       {{ $studentAnswer ? 'checked' : '' }}
                                                   @endif
                                            >
                                            <label class="form-check-label" for="option_{{ $option->id }}">
                                                {{ $option->option_text }}
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                    @else
                                    <div class="ms-8">
                                        @if($submission)
                                            @php
                                                $answer = $submission->answers()
                                                    ->where('question_id', $question->id)
                                                    ->first();
                                            @endphp
                                            <div class="alert alert-light-info p-4">
                                                <p class="text-gray-700 mb-0">{{ $answer->answer_text ?? '-' }}</p>
                                            </div>
                                        @else
                                            <p class="text-gray-600 fs-8">Belum dijawab</p>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        <!--end::Questions-->
                    </div>
                    <!--end::Main Content-->

                    <!--begin::Sidebar-->
                    <div class="col-lg-4">
                        <!--begin::Status Card-->
                        <div class="card mb-6">
                            <div class="card-body">
                                <h4 class="text-dark fw-bold fs-5 mb-4">Status Pengumpulan</h4>
                                
                                @if($isSubmitted)
                                    @php
                                        $actuallyLate = $assignment->due_date && $submission->submitted_at > $assignment->due_date;
                                    @endphp
                                    <div class="alert alert-light-success mb-4">
                                        <i class="ki-duotone ki-check-circle fs-2x text-success mb-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <div class="mt-2">
                                            <p class="text-gray-700 fw-semibold mb-1">Dikumpulkan</p>
                                            <small class="text-gray-600">{{ $submission->submitted_at->format('d M Y H:i') }}</small>
                                            @if($actuallyLate)
                                                <p class="text-danger fw-semibold mt-2 mb-0">⚠ Dikumpulkan Setelah Deadline</p>
                                            @else
                                                <p class="text-success fw-semibold mt-2 mb-0">✓ Dikumpulkan Tepat Waktu</p>
                                            @endif
                                        </div>
                                    </div>

                                    @if($submission->status === 'GRADED')
                                        <div class="alert alert-light-info">
                                            <p class="text-gray-700 fw-semibold mb-1">Nilai</p>
                                            <h3 class="text-info fw-bold mb-2">{{ $submission->score }}/{{ $assignment->max_score }}</h3>
                                            @if($submission->feedback)
                                                <div class="mt-3">
                                                    <p class="text-gray-700 fw-semibold mb-2">Feedback Pengajar:</p>
                                                    <p class="text-gray-600 fs-8 mb-0">{{ $submission->feedback }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <div class="alert alert-light-info">
                                            <p class="text-gray-700 fw-semibold mb-0">Menunggu penilaian dari pengajar</p>
                                        </div>
                                    @endif
                                @else
                                    @if(now() > $assignment->due_date)
                                        <div class="alert alert-light-danger mb-4">
                                            <i class="ki-duotone ki-time fs-2x text-danger mb-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <p class="text-gray-700 fw-semibold mb-0 mt-2">Deadline telah berlalu</p>
                                        </div>
                                    @else
                                        <a href="{{ route('assignments.submitForm', $assignment->id) }}" class="btn btn-success w-100 fw-bold">
                                            <i class="ki-duotone ki-send fs-3 me-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Kerjakan & Kumpulkan
                                        </a>
                                    @endif
                                @endif
                            </div>
                        </div>
                        <!--end::Status Card-->

                        <!--begin::Submission File Card-->
                        @if($isSubmitted && $submission->file_path)
                        <div class="card mb-6">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title fw-bold text-dark">
                                    <i class="ki-duotone ki-file-down me-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    File Submission
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <small class="text-gray-600 d-block mb-2">File yang diupload:</small>
                                    <a href="{{ asset('storage/' . $submission->file_path) }}" 
                                       class="btn btn-sm btn-light-info"
                                       download>
                                        <i class="ki-duotone ki-download-2 me-1">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        {{ basename($submission->file_path) }}
                                    </a>
                                </div>
                                <small class="text-gray-600">Diunggah: {{ $submission->submitted_at->format('d M Y H:i') }}</small>
                            </div>
                        </div>
                        @endif
                        <!--end::Submission File Card-->

                        <!--begin::Info Card-->
                        <div class="card">
                            <div class="card-body">
                                <h4 class="text-dark fw-bold fs-5 mb-4">Informasi</h4>
                                <div class="mb-4">
                                    <span class="text-gray-600 fw-semibold d-block mb-1">Tipe Soal</span>
                                    <span class="text-dark fw-bold">{{ $assignment->question_type === 'MULTIPLE_CHOICE' ? 'Pilihan Ganda' : 'Essay' }}</span>
                                </div>
                                <div class="mb-4">
                                    <span class="text-gray-600 fw-semibold d-block mb-1">Jumlah Soal</span>
                                    <span class="text-dark fw-bold">{{ $assignment->questions->count() }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-600 fw-semibold d-block mb-1">Pengajar</span>
                                    <span class="text-dark fw-bold">{{ $assignment->courseClass->teacher->name ?? 'TBD' }}</span>
                                </div>
                            </div>
                        </div>
                        <!--end::Info Card-->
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
