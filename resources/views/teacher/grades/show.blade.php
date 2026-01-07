@extends('layouts.master')

@section('content')
<div class="app-main flex-column flex-row-fluid mt-5" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                
                <div class="d-flex align-items-center mb-8">
                    <a href="{{ route('teacher.grades.index') }}" class="btn btn-icon btn-light me-4">
                        <i class="ki-duotone ki-arrow-left fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </a>
                    <div>
                        <h1 class="text-dark fw-bold fs-2x mb-2">Detail Nilai Mahasiswa</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">{{ $student->name }} ({{ $student->nim }})</p>
                    </div>
                </div>

                @foreach($coursesData as $courseData)
                <div class="card mb-6">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">{{ $courseData['course']->title }} - {{ $courseData['class']->title }}</h3>
                    </div>
                    <div class="card-body">
                        <!-- Statistics -->
                        <div class="row g-5 mb-8">
                            <div class="col-md-3">
                                <div class="border border-gray-300 border-dashed rounded p-4 text-center">
                                    <div class="fw-bold text-gray-600 mb-2">Total Tugas</div>
                                    <div class="fs-2x fw-bold text-dark">{{ $courseData['total_assignments'] }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border border-gray-300 border-dashed rounded p-4 text-center">
                                    <div class="fw-bold text-gray-600 mb-2">Selesai</div>
                                    <div class="fs-2x fw-bold text-success">{{ $courseData['completed_assignments'] }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border border-gray-300 border-dashed rounded p-4 text-center">
                                    <div class="fw-bold text-gray-600 mb-2">Rata-rata Nilai</div>
                                    <div class="fs-2x fw-bold text-primary">{{ number_format($courseData['average_score'], 1) }}</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border border-gray-300 border-dashed rounded p-4 text-center">
                                    <div class="fw-bold text-gray-600 mb-2">Progress</div>
                                    <div class="fs-2x fw-bold text-info">{{ number_format($courseData['completion_rate'], 1) }}%</div>
                                </div>
                            </div>
                        </div>

                        <!-- Assignments Table -->
                        <div class="table-responsive">
                            <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                                <thead>
                                    <tr class="fw-bold text-muted">
                                        <th class="min-w-200px">Judul Tugas</th>
                                        <th class="min-w-100px">Tipe</th>
                                        <th class="min-w-100px">Due Date</th>
                                        <th class="min-w-100px text-center">Skor Maks</th>
                                        <th class="min-w-100px text-center">Nilai</th>
                                        <th class="min-w-100px text-center">Persentase</th>
                                        <th class="min-w-125px text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($courseData['assignments'] as $assignment)
                                    <tr>
                                        <td>
                                            <span class="text-dark fw-bold fs-6">{{ $assignment['title'] }}</span>
                                        </td>
                                        <td>
                                            @if($assignment['question_type'] == 'ASSIGNMENT')
                                                <span class="badge badge-light-primary">Assignment</span>
                                            @elseif($assignment['question_type'] == 'QUIZ')
                                                <span class="badge badge-light-warning">Quiz</span>
                                            @else
                                                <span class="badge badge-light-danger">Exam</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="text-gray-800 fw-semibold d-block fs-7">
                                                {{ $assignment['due_date'] ? \Carbon\Carbon::parse($assignment['due_date'])->format('d M Y') : '-' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-gray-800 fw-bold">{{ $assignment['max_score'] }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if($assignment['score'] !== null)
                                                <span class="text-dark fw-bold fs-6">{{ $assignment['score'] }}</span>
                                            @else
                                                <span class="text-gray-500">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($assignment['percentage'] !== null)
                                                <span class="badge badge-light-primary fs-7 fw-bold">{{ number_format($assignment['percentage'], 1) }}%</span>
                                            @else
                                                <span class="text-gray-500">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($assignment['status'] == 'Sudah Dinilai')
                                                <span class="badge badge-success">{{ $assignment['status'] }}</span>
                                            @elseif($assignment['status'] == 'Menunggu Penilaian')
                                                <span class="badge badge-warning">{{ $assignment['status'] }}</span>
                                            @else
                                                <span class="badge badge-secondary">{{ $assignment['status'] }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-10">
                                            <span class="text-gray-600">Tidak ada tugas</span>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endforeach

                @if(count($coursesData) == 0)
                <div class="card">
                    <div class="card-body text-center py-20">
                        <i class="ki-duotone ki-file fs-5x text-gray-400 mb-5">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <p class="text-gray-600 fs-4">Mahasiswa belum terdaftar di kelas manapun</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
