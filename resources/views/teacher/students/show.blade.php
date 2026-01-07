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
                            <li class="breadcrumb-item"><a href="{{ route('teacher.classes.show', $courseClass->id) }}" class="text-gray-600 text-hover-primary">{{ $courseClass->title }}</a></li>
                            <li class="breadcrumb-item text-gray-900 active" aria-current="page">Detail Mahasiswa</li>
                        </ol>
                    </nav>
                </div>
                <!--end::Breadcrumb-->

                <!--begin::Student Profile-->
                <div class="card mb-6">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="symbol symbol-100px me-5">
                                <div class="symbol-label bg-light-primary text-primary fw-bold fs-1">
                                    {{ substr($studentData['name'], 0, 1) }}
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h2 class="fw-bold text-dark mb-2">{{ $studentData['name'] }}</h2>
                                <div class="text-gray-600 fs-6 mb-1">NIM: {{ $studentData['nim'] }}</div>
                                <div class="text-gray-600 fs-6 mb-1">Email: {{ $studentData['email'] }}</div>
                                <div class="text-gray-600 fs-6">Terdaftar sejak: {{ $studentData['enrolled_at'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Student Profile-->

                <!--begin::Statistics-->
                <div class="row g-6 mb-6">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <div class="fs-2x fw-bold text-dark mb-2">{{ $stats['total_assignments'] }}</div>
                                <div class="fs-7 text-gray-600">Total Tugas</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <div class="fs-2x fw-bold text-primary mb-2">{{ $stats['submitted_assignments'] }}</div>
                                <div class="fs-7 text-gray-600">Tugas Dikumpulkan</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <div class="fs-2x fw-bold text-success mb-2">{{ $stats['graded_assignments'] }}</div>
                                <div class="fs-7 text-gray-600">Tugas Dinilai</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <div class="fs-2x fw-bold text-warning mb-2">{{ $stats['average_grade'] }}</div>
                                <div class="fs-7 text-gray-600">Nilai Rata-rata</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Statistics-->

                <!--begin::Assignment History-->
                <div class="card">
                    <div class="card-header border-0 pt-6">
                        <h3 class="card-title fw-bold text-dark">Riwayat Tugas</h3>
                    </div>
                    <div class="card-body py-4">
                        <div class="table-responsive">
                            <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                                <thead>
                                    <tr class="fw-bold text-muted">
                                        <th class="min-w-200px">Judul Tugas</th>
                                        <th class="min-w-100px">Tipe</th>
                                        <th class="min-w-100px">Due Date</th>
                                        <th class="min-w-125px">Waktu Submit</th>
                                        <th class="min-w-80px text-center">Nilai</th>
                                        <th class="min-w-125px text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($assignments as $assignment)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="d-flex justify-content-start flex-column">
                                                    <span class="text-dark fw-bold fs-6">{{ $assignment['title'] }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-light-info">{{ $assignment['type'] }}</span>
                                        </td>
                                        <td>
                                            <span class="text-gray-800 fw-semibold d-block fs-7">{{ $assignment['due_date'] }}</span>
                                        </td>
                                        <td>
                                            <span class="text-gray-800 fw-semibold d-block fs-7">{{ $assignment['submitted_at'] }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if($assignment['score'] !== null)
                                                <span class="badge badge-light-primary fs-7 fw-bold">
                                                    {{ $assignment['score'] }}/{{ $assignment['max_score'] }}
                                                </span>
                                            @else
                                                <span class="text-gray-500">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($assignment['status'] == 'GRADED')
                                                <span class="badge badge-success">Dinilai</span>
                                            @elseif(in_array($assignment['status'], ['SUBMITTED', 'LATE']))
                                                <span class="badge badge-warning">Menunggu Penilaian</span>
                                            @else
                                                <span class="badge badge-secondary">Belum Dikumpulkan</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-10">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="ki-duotone ki-file fs-3x text-gray-400 mb-3">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <p class="text-gray-600 fs-5 fw-semibold mb-0">Belum ada tugas</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!--end::Assignment History-->

            </div>
        </div>
    </div>
</div>
@endsection
