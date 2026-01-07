@extends('layouts.master')

@section('title', 'Detail Laporan - ' . $student->name)

@section('content')
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                        Detail Laporan Belajar</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-500 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('admin.learning-reports.index') }}" class="text-muted text-hover-primary">Laporan Belajar</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-500 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Detail</li>
                    </ul>
                </div>
                <div class="d-flex align-items-center gap-2 gap-lg-3">
                    <a href="{{ route('admin.learning-reports.index') }}" class="btn btn-sm btn-light">
                        <i class="ki-duotone ki-arrow-left fs-3">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-fluid">

                {{-- Student Profile Card --}}
                <div class="card mb-5">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="symbol symbol-75px me-5">
                                <div class="symbol-label bg-light-primary text-primary fw-bold fs-2x">
                                    {{ strtoupper(substr($student->name, 0, 2)) }}
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h2 class="mb-1">{{ $student->name }}</h2>
                                <div class="text-muted">
                                    <span class="me-3">
                                        <i class="ki-duotone ki-badge fs-3 me-1">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                            <span class="path4"></span>
                                            <span class="path5"></span>
                                        </i>
                                        NIM: {{ $student->nim }}
                                    </span>
                                    <span>
                                        <i class="ki-duotone ki-sms fs-3 me-1">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        {{ $student->email }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Overall Statistics --}}
                <div class="row g-5 mb-5">
                    <div class="col-md-3">
                        <div class="card card-flush h-100">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="ki-duotone ki-book-open fs-3x text-primary me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                    <div>
                                        <span class="text-gray-500 fs-7 d-block">Total Kursus</span>
                                        <span class="fs-2x fw-bold text-gray-900">{{ count($coursesData) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-flush h-100">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="ki-duotone ki-document fs-3x text-success me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <div>
                                        <span class="text-gray-500 fs-7 d-block">Tugas Selesai</span>
                                        <span class="fs-2x fw-bold text-gray-900">{{ collect($coursesData)->sum('completed_assignments') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-flush h-100">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="ki-duotone ki-time fs-3x text-warning me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <div>
                                        <span class="text-gray-500 fs-7 d-block">Tugas Pending</span>
                                        <span class="fs-2x fw-bold text-gray-900">{{ collect($coursesData)->sum('pending_assignments') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-flush h-100">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="ki-duotone ki-chart-simple fs-3x text-info me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                    <div>
                                        <span class="text-gray-500 fs-7 d-block">Rata-rata Nilai</span>
                                        @php
                                            $totalScore = 0;
                                            $totalMax = 0;
                                            foreach($coursesData as $cd) {
                                                foreach($cd['assignments'] as $a) {
                                                    if ($a['score'] !== null) {
                                                        $totalScore += $a['score'];
                                                        $totalMax += $a['max_score'];
                                                    }
                                                }
                                            }
                                            $overallAverage = $totalMax > 0 ? round(($totalScore / $totalMax) * 100, 2) : 0;
                                        @endphp
                                        <span class="fs-2x fw-bold text-gray-900">{{ $overallAverage > 0 ? number_format($overallAverage, 1) : '-' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Course Details --}}
                @foreach($coursesData as $courseData)
                    <div class="card mb-5">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="fw-bold">{{ $courseData['course']->title }}</h3>
                            </div>
                            <div class="card-toolbar">
                                <span class="badge badge-light-primary">{{ $courseData['class']->title }}</span>
                            </div>
                        </div>
                        <div class="card-body">
                            {{-- Course Summary --}}
                            <div class="row mb-5">
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="ki-duotone ki-user fs-2 text-muted me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <div>
                                            <span class="text-muted fs-7 d-block">Pengajar</span>
                                            <span class="fw-bold">{{ $courseData['teacher']->name }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="ki-duotone ki-calendar fs-2 text-muted me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <div>
                                            <span class="text-muted fs-7 d-block">Terdaftar</span>
                                            <span class="fw-bold">{{ $courseData['enrolled_at']->format('d M Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="ki-duotone ki-chart-line-up fs-2 text-muted me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <div>
                                            <span class="text-muted fs-7 d-block">Progress</span>
                                            <span class="fw-bold">{{ number_format($courseData['completion_rate'], 1) }}%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="ki-duotone ki-star fs-2 text-muted me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <div>
                                            <span class="text-muted fs-7 d-block">Rata-rata</span>
                                            <span class="fw-bold">{{ $courseData['average_score'] > 0 ? number_format($courseData['average_score'], 1) : '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Assignments Table --}}
                            <div class="table-responsive">
                                <table class="table align-middle table-row-dashed fs-6 gy-5">
                                    <thead>
                                        <tr class="text-start text-gray-600 fw-bold fs-7 text-uppercase gs-0">
                                            <th class="min-w-200px">Tugas/Kuis</th>
                                            <th class="min-w-100px">Tipe</th>
                                            <th class="min-w-120px text-center">Status</th>
                                            <th class="min-w-100px text-center">Skor</th>
                                            <th class="min-w-100px text-center">Persentase</th>
                                            <th class="min-w-150px">Deadline</th>
                                            <th class="min-w-150px">Tanggal Dinilai</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-gray-700 fw-semibold">
                                        @forelse($courseData['assignments'] as $assignment)
                                            <tr>
                                                <td>
                                                    <span class="text-dark fw-bold fs-6">{{ $assignment['title'] }}</span>
                                                </td>
                                                <td>
                                                    @php
                                                        $typeClass = 'badge-light-primary';
                                                        $typeText = 'Tugas';
                                                        if ($assignment['type'] === 'quiz') {
                                                            $typeClass = 'badge-light-info';
                                                            $typeText = 'Kuis';
                                                        } elseif ($assignment['type'] === 'exam') {
                                                            $typeClass = 'badge-light-warning';
                                                            $typeText = 'Ujian';
                                                        }
                                                    @endphp
                                                    <span class="badge {{ $typeClass }} fs-7">{{ $typeText }}</span>
                                                </td>
                                                <td class="text-center">
                                                    @if($assignment['status'] === 'Sudah Dinilai')
                                                        <span class="badge badge-success fs-7">{{ $assignment['status'] }}</span>
                                                    @elseif($assignment['status'] === 'Menunggu Penilaian')
                                                        <span class="badge badge-warning fs-7">{{ $assignment['status'] }}</span>
                                                    @else
                                                        <span class="badge badge-secondary fs-7">{{ $assignment['status'] }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($assignment['score'] !== null)
                                                        <div class="d-flex flex-column align-items-center">
                                                            <span class="text-dark fw-bold fs-6">{{ $assignment['score'] }}/{{ $assignment['max_score'] }}</span>
                                                        </div>
                                                    @else
                                                        <span class="text-gray-600">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($assignment['percentage'] !== null)
                                                        @php
                                                            $percentClass = 'badge-secondary';
                                                            if ($assignment['percentage'] >= 85) $percentClass = 'badge-success';
                                                            elseif ($assignment['percentage'] >= 70) $percentClass = 'badge-primary';
                                                            elseif ($assignment['percentage'] >= 60) $percentClass = 'badge-warning';
                                                            else $percentClass = 'badge-danger';
                                                        @endphp
                                                        <span class="badge {{ $percentClass }} fw-bold fs-7 px-3 py-2">{{ number_format($assignment['percentage'], 1) }}%</span>
                                                    @else
                                                        <span class="text-gray-600">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($assignment['deadline'])
                                                        <span class="text-gray-700 fw-semibold">{{ \Carbon\Carbon::parse($assignment['deadline'])->format('d M Y, H:i') }}</span>
                                                    @else
                                                        <span class="text-gray-600">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($assignment['graded_at'])
                                                        <span class="text-gray-700 fw-semibold">{{ \Carbon\Carbon::parse($assignment['graded_at'])->format('d M Y, H:i') }}</span>
                                                    @else
                                                        <span class="text-gray-600">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-10">
                                                    <div class="d-flex flex-column align-items-center">
                                                        <i class="ki-duotone ki-information-5 fs-5x text-gray-400 mb-3">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                            <span class="path3"></span>
                                                        </i>
                                                        <p class="text-gray-600 fs-6 mb-0">Tidak ada tugas/kuis</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if(count($coursesData) === 0)
                    <div class="card">
                        <div class="card-body text-center py-10">
                            <i class="ki-duotone ki-information-5 fs-5x text-muted mb-3">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                            </i>
                            <p class="text-muted fs-5">Mahasiswa belum terdaftar di kursus manapun</p>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection
