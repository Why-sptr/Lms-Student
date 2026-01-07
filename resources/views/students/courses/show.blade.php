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
                    <a href="{{ route('courses.index') }}" class="text-gray-600 text-hover-primary fw-semibold fs-6">
                        <i class="ki-duotone ki-arrow-left fs-3 me-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Kembali ke Kursus Saya
                    </a>
                </div>
                <!--end::Breadcrumb-->

                <!--begin::Course Header-->
                <div class="card mb-8">
                    <div class="card-body p-8">
                        <div class="row">
                            <div class="col-lg-8">
                                <h1 class="text-dark fw-bold fs-2x mb-3">{{ $courseClass->title }}</h1>
                                <p class="text-gray-600 fw-semibold fs-6 mb-6">{{ $courseClass->course->title }}</p>
                                
                                @if($courseClass->description)
                                <p class="text-gray-700 fs-6 mb-6">{{ $courseClass->description }}</p>
                                @endif

                                <div class="d-flex flex-wrap gap-6">
                                    <div class="d-flex align-items-center">
                                        <i class="ki-duotone ki-user-tick fs-3x text-warning me-3">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <div>
                                            <span class="text-gray-600 fw-semibold d-block fs-7">Pengajar</span>
                                            <span class="text-dark fw-bold fs-6">{{ $courseClass->teacher->name ?? '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="ki-duotone ki-calendar fs-3x text-info me-3">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <div>
                                            <span class="text-gray-600 fw-semibold d-block fs-7">Periode</span>
                                            <span class="text-dark fw-bold fs-6">
                                                @if($courseClass->start_date)
                                                    {{ \Carbon\Carbon::parse($courseClass->start_date)->format('d M Y') }} - {{ $courseClass->end_date ? \Carbon\Carbon::parse($courseClass->end_date)->format('d M Y') : 'TBD' }}
                                                @else
                                                    TBD
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="card border border-gray-300 bg-light">
                                    <div class="card-body text-center">
                                        <span class="text-gray-700 fw-semibold d-block fs-6 mb-2">Progress Belajar</span>
                                        <span class="text-dark fw-bold fs-3x mb-3 d-block">{{ $enrollment->progress_percentage ?? 0 }}%</span>
                                        <div class="progress h-6px bg-white mb-4">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $enrollment->progress_percentage ?? 0 }}%" aria-valuenow="{{ $enrollment->progress_percentage ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <span class="text-gray-600 fw-semibold fs-7">Terdaftar sejak {{ $enrollment->enroll_date->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Course Header-->

                <!--begin::Course Content-->
                <div class="row g-6">
                    <!--begin::Main Content-->
                    <div class="col-lg-8">
                        <!--begin::Modules-->
                        @if($modules->count() > 0)
                        <div class="card mb-6">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title fw-bold text-dark fs-3">
                                    <i class="ki-duotone ki-book me-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Materi Pembelajaran
                                </h3>
                            </div>
                            <div class="card-body py-4">
                                <div class="list-group list-group-flush">
                                    @foreach($modules as $module)
                                    <a href="{{ route('modules.show', $module->id) }}" class="list-group-item list-group-item-action px-0 py-4 transition-all hover:bg-gray-50">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <div class="d-flex align-items-center gap-3 mb-2">
                                                    <h5 class="text-dark fw-bold mb-0">{{ $module->title }}</h5>
                                                    <span class="badge badge-light-{{ $module->type === 'VIDEO' ? 'danger' : ($module->type === 'DOCUMENT' ? 'warning' : 'info') }} fs-8">
                                                        {{ $module->type }}
                                                    </span>
                                                </div>
                                                @if($module->description)
                                                <p class="text-gray-600 fs-8 mb-2">{{ Str::limit($module->description, 80) }}</p>
                                                @endif
                                                <div class="d-flex gap-3 flex-wrap">
                                                    <small class="text-gray-600">
                                                        <i class="ki-duotone ki-calendar fs-6 me-1">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                        </i>
                                                        {{ $module->created_at->format('d M Y') }}
                                                    </small>
                                                    @if($module->attachment)
                                                    <small class="text-info fw-semibold">
                                                        <i class="ki-duotone ki-file fs-6 me-1">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                        </i>
                                                        Ada file attachment
                                                    </small>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="ms-3">
                                                <i class="ki-duotone ki-arrow-right fs-3 text-gray-400 group-hover:text-primary transition-colors">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </div>
                                        </div>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif
                        <!--end::Modules-->

                        <!--begin::Assignments-->
                        @if($assignments->count() > 0)
                        <div class="card">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title fw-bold text-dark fs-3">
                                    <i class="ki-duotone ki-notepad me-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Tugas & Kuis
                                </h3>
                            </div>
                            <div class="card-body py-4">
                                <div class="table-responsive">
                                    <table class="table align-middle fs-8">
                                        <thead>
                                            <tr class="text-start text-gray-400 fw-bold">
                                                <th>Judul</th>
                                                <th>Tipe</th>
                                                <th>Deadline</th>
                                                <th>Status</th>
                                                <th class="text-end">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($assignments as $assignment)
                                            <tr>
                                                <td>
                                                    <span class="fw-bold text-dark">{{ $assignment->title }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge badge-light-info">{{ ucfirst(strtolower($assignment->question_type)) }}</span>
                                                </td>
                                                <td>
                                                    <span class="text-gray-700">{{ $assignment->due_date->format('d M Y H:i') }}</span>
                                                </td>
                                                <td>
                                                    @php
                                                        $submission = $assignment->submissions()
                                                            ->where('student_id', auth()->id())
                                                            ->first();
                                                    @endphp
                                                    @if(!$submission)
                                                        @if(now() > $assignment->due_date)
                                                            <span class="badge badge-light-danger">Terlambat</span>
                                                        @else
                                                            <span class="badge badge-light-warning">Belum Dikumpulkan</span>
                                                        @endif
                                                    @else
                                                        @if($submission->status === 'GRADED')
                                                            <span class="badge badge-light-success">Dinilai: {{ $submission->score }}</span>
                                                        @else
                                                            <span class="badge badge-light-info">Dikumpulkan</span>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('assignments.show', $assignment->id) }}" class="btn btn-sm btn-light-primary">
                                                        Lihat
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="card">
                            <div class="card-body text-center py-10">
                                <i class="ki-duotone ki-file-down fs-5x text-gray-400 mb-5">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <p class="text-gray-600 fs-5">Belum ada tugas atau kuis</p>
                            </div>
                        </div>
                        @endif
                        <!--end::Assignments-->
                    </div>
                    <!--end::Main Content-->

                    <!--begin::Sidebar-->
                    <div class="col-lg-4">
                        <!--begin::Quick Info-->
                        <div class="card mb-6">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title fw-bold text-dark">Informasi Kursus</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-gray-600 fw-semibold">Materi</span>
                                        <span class="badge badge-light-primary">{{ $modules->count() }}</span>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-gray-600 fw-semibold">Tugas/Kuis</span>
                                        <span class="badge badge-light-info">{{ $assignments->count() }}</span>
                                    </div>
                                </div>
                                <div class="separator my-4"></div>
                                <div>
                                    <span class="text-gray-600 fw-semibold d-block mb-2">Kapasitas Kelas</span>
                                    @php
                                        $enrolledCount = $courseClass->enrollments()->where('is_active', true)->count();
                                        $maxStudent = $courseClass->max_student ?? 30;
                                    @endphp
                                    <div class="progress progress-sm mb-2">
                                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ ($enrolledCount / $maxStudent) * 100 }}%"></div>
                                    </div>
                                    <span class="text-gray-700 fs-8">{{ $enrolledCount }}/{{ $maxStudent }} siswa</span>
                                </div>
                            </div>
                        </div>
                        <!--end::Quick Info-->

                        <!--begin::Actions-->
                        <div class="card">
                            <div class="card-body">
                                <a href="{{ route('assignments.index') }}" class="btn btn-light-primary w-100 mb-2">
                                    <i class="ki-duotone ki-document fs-3 me-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Lihat Semua Tugas
                                </a>
                                <a href="{{ route('enrollments.index') }}" class="btn btn-light-secondary w-100">
                                    <i class="ki-duotone ki-arrow-left fs-3 me-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Kembali ke Daftar Kursus
                                </a>
                            </div>
                        </div>
                        <!--end::Actions-->
                    </div>
                    <!--end::Sidebar-->
                </div>
                <!--end::Course Content-->

            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
</div>
<!--end::Main-->
@endsection
