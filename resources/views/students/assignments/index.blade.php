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
                <div class="mb-8">
                    <h1 class="text-dark fw-bold fs-2x mb-2">Tugas & Kuis</h1>
                    <p class="text-gray-600 fw-semibold fs-6 mb-0">Kelola dan kerjakan tugas dari kursus Anda</p>
                </div>
                <!--end::Header-->

                @if(count($groupedAssignments) > 0)
                    @foreach($groupedAssignments as $group)
                    <!--begin::Course Group-->
                    <div class="card mb-6">
                        <!--begin::Card Header-->
                        <div class="card-header border-0 pt-6">
                            <div class="card-title flex-column">
                                <h3 class="fw-bold text-dark mb-1">{{ $group['course']->title }}</h3>
                                <span class="text-gray-600 fw-semibold fs-7">
                                    <i class="ki-duotone ki-abstract-26 fs-6 me-1">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    {{ $group['courseClass']->title }}
                                </span>
                            </div>
                            <div class="card-toolbar">
                                <span class="badge badge-light-primary fs-7 fw-bold">
                                    {{ $group['assignments']->count() }} Tugas
                                </span>
                            </div>
                        </div>
                        <!--end::Card Header-->

                        <!--begin::Card Body-->
                        <div class="card-body py-4">
                            <div class="table-responsive">
                                <table class="table align-middle table-row-dashed fs-6 gy-3">
                                    <thead>
                                        <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                            <th class="min-w-200px">Judul Tugas</th>
                                            <th class="min-w-100px">Tipe</th>
                                            <th class="min-w-150px">Deadline</th>
                                            <th class="min-w-120px">Status</th>
                                            <th class="min-w-100px text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-gray-600 fw-semibold">
                                        @foreach($group['assignments'] as $assignment)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-40px me-3">
                                                        <div class="symbol-label bg-light-{{ $assignment->question_type === 'ASSIGNMENT' ? 'primary' : ($assignment->question_type === 'QUIZ' ? 'warning' : 'danger') }}">
                                                            <i class="ki-duotone ki-{{ $assignment->question_type === 'ASSIGNMENT' ? 'notepad' : 'questionnaire-tablet' }} fs-2x text-{{ $assignment->question_type === 'ASSIGNMENT' ? 'primary' : ($assignment->question_type === 'QUIZ' ? 'warning' : 'danger') }}">
                                                                <span class="path1"></span>
                                                                <span class="path2"></span>
                                                            </i>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-start flex-column">
                                                        <a href="{{ route('assignments.show', $assignment->id) }}" class="text-dark fw-bold text-hover-primary fs-6">
                                                            {{ $assignment->title }}
                                                        </a>
                                                        <span class="text-gray-500 fw-semibold fs-8">
                                                            {{ $assignment->questions->count() }} Soal
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($assignment->question_type === 'ASSIGNMENT')
                                                    <span class="badge badge-light-primary">Tugas</span>
                                                @elseif($assignment->question_type === 'QUIZ')
                                                    <span class="badge badge-light-warning">Kuis</span>
                                                @else
                                                    <span class="badge badge-light-danger">Ujian</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span class="text-gray-700 fw-bold">{{ $assignment->due_date->format('d M Y') }}</span>
                                                    <span class="text-gray-500 fs-8">{{ $assignment->due_date->format('H:i') }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                @if(!$assignment->submission)
                                                    @if(now() > $assignment->due_date)
                                                        <span class="badge badge-light-danger">
                                                            <i class="ki-duotone ki-cross-circle fs-6 me-1">
                                                                <span class="path1"></span>
                                                                <span class="path2"></span>
                                                            </i>
                                                            Terlambat
                                                        </span>
                                                    @else
                                                        <span class="badge badge-light-warning">
                                                            <i class="ki-duotone ki-time fs-6 me-1">
                                                                <span class="path1"></span>
                                                                <span class="path2"></span>
                                                            </i>
                                                            Belum Dikumpulkan
                                                        </span>
                                                    @endif
                                                @else
                                                    @php
                                                        $isLate = $assignment->due_date && $assignment->submission->submitted_at > $assignment->due_date;
                                                    @endphp
                                                    @if($assignment->submission->status === 'GRADED')
                                                        <span class="badge badge-light-success">
                                                            <i class="ki-duotone ki-check-circle fs-6 me-1">
                                                                <span class="path1"></span>
                                                                <span class="path2"></span>
                                                            </i>
                                                            Dinilai: {{ $assignment->submission->score }}
                                                        </span>
                                                    @elseif($isLate)
                                                        <span class="badge badge-light-danger">
                                                            <i class="ki-duotone ki-information fs-6 me-1">
                                                                <span class="path1"></span>
                                                                <span class="path2"></span>
                                                                <span class="path3"></span>
                                                            </i>
                                                            Terlambat Dikumpulkan
                                                        </span>
                                                    @else
                                                        <span class="badge badge-light-info">
                                                            <i class="ki-duotone ki-check fs-6 me-1">
                                                                <span class="path1"></span>
                                                                <span class="path2"></span>
                                                            </i>
                                                            Dikumpulkan
                                                        </span>
                                                    @endif
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('assignments.show', $assignment->id) }}" class="btn btn-sm btn-light-primary">
                                                    <i class="ki-duotone ki-eye fs-6 me-1">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                        <span class="path3"></span>
                                                    </i>
                                                    Lihat
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!--end::Card Body-->
                    </div>
                    <!--end::Course Group-->
                    @endforeach
                @else
                <div class="card">
                    <div class="card-body text-center py-15">
                        <i class="ki-duotone ki-file-down fs-5x text-gray-400 mb-5">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <p class="text-gray-600 fs-5 mb-6">Belum ada tugas atau kuis dari kursus Anda</p>
                        <a href="{{ route('courses.index') }}" class="btn btn-primary">
                            <i class="ki-duotone ki-arrow-left me-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Kembali ke Kursus Saya
                        </a>
                    </div>
                </div>
                @endif

            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
</div>
<!--end::Main-->
@endsection
