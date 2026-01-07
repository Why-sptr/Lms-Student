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
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb text-gray-600 fw-semibold fs-6 mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('teacher.classes.index') }}" class="text-gray-600 text-hover-primary">Kelas Saya</a></li>
                            <li class="breadcrumb-item text-gray-900 active" aria-current="page">{{ $classData['title'] }}</li>
                        </ol>
                    </nav>
                </div>
                <!--end::Breadcrumb-->

                <!--begin::Course Header-->
                <div class="card mb-6">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-9">
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge badge-primary fs-6 fw-bold me-3">{{ $classData['course_slug'] }}</span>
                                    @if($classData['status'] === 'ACTIVE')
                                        <span class="badge badge-light-success fs-7 fw-semibold">Aktif</span>
                                    @else
                                        <span class="badge badge-light-secondary fs-7 fw-semibold">Tidak Aktif</span>
                                    @endif
                                </div>
                                <h1 class="text-dark fw-bold fs-2x mb-3">{{ $classData['title'] }}</h1>
                                <p class="text-gray-600 fs-6 mb-2">{{ $classData['course_title'] }}</p>
                                @if($classData['description'])
                                    <p class="text-gray-700 fs-6 mb-4">{{ $classData['description'] }}</p>
                                @endif
                                
                                <!--begin::Stats-->
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <i class="ki-duotone ki-profile-user fs-2x text-primary me-3">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                            </i>
                                            <div>
                                                <div class="fs-4 fw-bold text-dark">{{ $classData['students_count'] }}/{{ $classData['max_students'] }}</div>
                                                <div class="fs-7 text-gray-600">Mahasiswa</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <i class="ki-duotone ki-document fs-2x text-success me-3">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <div>
                                                <div class="fs-4 fw-bold text-dark">{{ $classData['materials_count'] }}</div>
                                                <div class="fs-7 text-gray-600">Materi</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <i class="ki-duotone ki-note-2 fs-2x text-warning me-3">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                            </i>
                                            <div>
                                                <div class="fs-4 fw-bold text-dark">{{ $classData['assignments_count'] }}</div>
                                                <div class="fs-7 text-gray-600">Tugas</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end::Stats-->
                            </div>
                            <div class="col-md-3 d-flex align-items-center justify-content-end">
                                <div class="text-end">
                                    <a href="{{ route('teacher.materials.create', $classData['id']) }}" class="btn btn-primary fw-bold mb-2 w-100">
                                        <i class="ki-duotone ki-plus fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Tambah Materi
                                    </a>
                                    <a href="{{ route('teacher.classes.settings', $classData['id']) }}" class="btn btn-light-primary fw-bold w-100">
                                        <i class="ki-duotone ki-setting-3 fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                            <span class="path4"></span>
                                            <span class="path5"></span>
                                        </i>
                                        Pengaturan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Course Header-->

                <!--begin::Tabs-->
                <div class="card mb-6">
                    <div class="card-header border-0 pt-5">
                        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x fs-6 fw-bold border-0">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#kt_materials_tab">Materi</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_assignments_tab">Tugas</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_students_tab">Mahasiswa</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#kt_grades_tab">Nilai</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!--end::Tabs-->

                <!--begin::Tab Content-->
                <div class="tab-content">
                    
                    <!--begin::Materials Tab-->
                    <div class="tab-pane fade show active" id="kt_materials_tab">
                        <!--begin::Materials List-->
                        <div class="card">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title fw-bold text-dark fs-3">Daftar Materi</h3>
                                <div class="card-toolbar">
                                    <a href="{{ route('teacher.materials.create', $classData['id']) }}" class="btn btn-sm btn-primary fw-bold">
                                        <i class="ki-duotone ki-plus fs-3">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Tambah Materi
                                    </a>
                                </div>
                            </div>
                            <div class="card-body py-4">
                                @forelse($materials as $material)
                                <!--begin::Material Item-->
                                <div class="d-flex align-items-center border border-gray-300 rounded p-5 mb-4">
                                    <div class="symbol symbol-50px me-4">
                                        <span class="symbol-label bg-light-primary">
                                            <i class="ki-duotone ki-file fs-2x text-primary">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <a href="{{ route('modules.show', $material['id']) }}" class="text-dark text-hover-primary fw-bold fs-5 d-block mb-1">{{ $material['title'] }}</a>
                                        <span class="text-gray-600 fw-semibold fs-7">{{ $material['type'] }} • Ditambahkan {{ $material['uploaded_at'] }}</span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('teacher.materials.edit', $material['id']) }}" class="btn btn-sm btn-light-primary fw-bold">Edit</a>
                                        <form action="{{ route('teacher.materials.destroy', $material['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light-danger fw-bold">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                                <!--end::Material Item-->
                                @empty
                                <div class="text-center py-10">
                                    <i class="ki-duotone ki-information-5 fs-5x text-gray-400 mb-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                    <p class="text-gray-600 fs-6 mb-0">Belum ada materi</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                        <!--end::Materials List-->
                    </div>
                    <!--end::Materials Tab-->

                    <!--begin::Assignments Tab-->
                    <div class="tab-pane fade" id="kt_assignments_tab">
                        <!--begin::Assignments List-->
                        <div class="card">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title fw-bold text-dark fs-3">Daftar Tugas</h3>
                                <div class="card-toolbar">
                                    <a href="{{ route('teacher.assignments.create', $classData['id']) }}" class="btn btn-sm btn-primary fw-bold">
                                        <i class="ki-duotone ki-plus fs-3">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Tambah Tugas
                                    </a>
                                </div>
                            </div>
                            <div class="card-body py-4">
                                @forelse($assignments as $assignment)
                                <!--begin::Assignment Item-->
                                <div class="card border border-gray-300 mb-4">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <a href="{{ route('teacher.assignments.show', $assignment['id']) }}" class="text-dark text-hover-primary fw-bold fs-4 d-block mb-2">{{ $assignment['title'] }}</a>
                                                <p class="text-gray-600 fs-6 mb-3">{{ $assignment['description'] }}</p>
                                                <div class="d-flex gap-4">
                                                    <div>
                                                        <span class="text-gray-600 fs-7">Due Date:</span>
                                                        <span class="text-dark fw-bold fs-7">{{ $assignment['due_date'] }}</span>
                                                    </div>
                                                    <div>
                                                        <span class="text-gray-600 fs-7">Submission:</span>
                                                        <span class="text-dark fw-bold fs-7">{{ $assignment['submissions'] }}/{{ $classData['students_count'] }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <span class="badge badge-light-{{ $assignment['status'] == 'active' ? 'success' : 'danger' }} fs-7 fw-bold">
                                                {{ ucfirst($assignment['status']) }}
                                            </span>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('teacher.assignments.show', $assignment['id']) }}" class="btn btn-sm btn-primary fw-bold">Lihat Detail</a>
                                            <a href="{{ route('teacher.assignments.edit', $assignment['id']) }}" class="btn btn-sm btn-light-primary fw-bold">Edit</a>
                                            <form action="{{ route('teacher.assignments.destroy', $assignment['id']) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light-danger fw-bold">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!--end::Assignment Item-->
                                @empty
                                <div class="text-center py-10">
                                    <i class="ki-duotone ki-information-5 fs-5x text-gray-400 mb-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                    <p class="text-gray-600 fs-6 mb-0">Belum ada tugas</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                        <!--end::Assignments List-->
                    </div>
                    <!--end::Assignments Tab-->

                    <!--begin::Students Tab-->
                    <div class="tab-pane fade" id="kt_students_tab">
                        <!--begin::Students Table-->
                        <div class="card">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title fw-bold text-dark fs-3">Daftar Mahasiswa</h3>
                                <div class="card-toolbar">
                                    <input type="text" class="form-control form-control-sm w-250px" placeholder="Cari mahasiswa...">
                                </div>
                            </div>
                            <div class="card-body py-4">
                                <div class="table-responsive">
                                    <table class="table table-row-bordered gy-5">
                                        <thead>
                                            <tr class="fw-bold fs-6 text-gray-800">
                                                <th>NIM</th>
                                                <th>Nama</th>
                                                <th>Email</th>
                                                <th>Kehadiran</th>
                                                <th>Tugas</th>
                                                <th>Nilai Akhir</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($students as $student)
                                            <tr>
                                                <td>{{ $student['nim'] }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="symbol symbol-35px me-3">
                                                            <div class="symbol-label bg-light-primary text-primary fw-bold fs-6">
                                                                {{ substr($student['name'], 0, 1) }}
                                                            </div>
                                                        </div>
                                                        <div class="fw-bold text-dark">{{ $student['name'] }}</div>
                                                    </div>
                                                </td>
                                                <td class="text-gray-600">{{ $student['email'] }}</td>
                                                <td>
                                                    <span class="badge badge-light-success fw-bold">{{ $student['attendance'] }}%</span>
                                                </td>
                                                <td>
                                                    <span class="text-gray-700 fw-semibold">{{ $student['completed_assignments'] }}/{{ $classData['assignments_count'] }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $student['final_grade'] }}</span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('teacher.students.show', $student['enrollment_id']) }}" class="btn btn-sm btn-light-primary fw-bold">Detail</a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-10">
                                                    <i class="ki-duotone ki-information-5 fs-5x text-gray-400 mb-3">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                        <span class="path3"></span>
                                                    </i>
                                                    <p class="text-gray-600 fs-6 mb-0">Belum ada mahasiswa terdaftar</p>
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!--end::Students Table-->
                    </div>
                    <!--end::Students Tab-->

                    <!--begin::Grades Tab-->
                    <div class="tab-pane fade" id="kt_grades_tab">
                        <!--begin::Grades Summary-->
                        <div class="card">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title fw-bold text-dark fs-3">Statistik Nilai</h3>
                            </div>
                            <div class="card-body">
                                <!--begin::Stats-->
                                <div class="row g-6 mb-8">
                                    <div class="col-md-3">
                                        <div class="border border-gray-300 rounded p-6 text-center">
                                            <div class="fs-2x fw-bold text-dark mb-2">{{ $gradeStats['average'] }}</div>
                                            <div class="fs-7 text-gray-600">Rata-rata Kelas</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="border border-gray-300 rounded p-6 text-center">
                                            <div class="fs-2x fw-bold text-success mb-2">{{ $gradeStats['highest'] }}</div>
                                            <div class="fs-7 text-gray-600">Nilai Tertinggi</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="border border-gray-300 rounded p-6 text-center">
                                            <div class="fs-2x fw-bold text-danger mb-2">{{ $gradeStats['lowest'] }}</div>
                                            <div class="fs-7 text-gray-600">Nilai Terendah</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="border border-gray-300 rounded p-6 text-center">
                                            <div class="fs-2x fw-bold text-primary mb-2">{{ $gradeStats['passed'] }}%</div>
                                            <div class="fs-7 text-gray-600">Kelulusan</div>
                                        </div>
                                    </div>
                                </div>
                                <!--end::Stats-->

                                <!--begin::Grade Distribution-->
                                <div class="mb-8">
                                    <h4 class="fw-bold text-dark mb-4">Distribusi Nilai</h4>
                                    @foreach($gradeDistribution as $grade)
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="fw-bold text-dark me-3" style="width: 50px;">{{ $grade['grade'] }}</div>
                                        <div class="flex-grow-1">
                                            <div class="progress h-20px">
                                                <div class="progress-bar bg-{{ $grade['color'] }}" role="progressbar" style="width: {{ $grade['percentage'] }}%"></div>
                                            </div>
                                        </div>
                                        <div class="fw-bold text-gray-700 ms-3" style="width: 80px;">{{ $grade['count'] }} mahasiswa</div>
                                    </div>
                                    @endforeach
                                </div>
                                <!--end::Grade Distribution-->
                            </div>
                        </div>
                        <!--end::Grades Summary-->
                    </div>
                    <!--end::Grades Tab-->

                </div>
                <!--end::Tab Content-->

            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
</div>
<!--end::Main-->
@endsection
