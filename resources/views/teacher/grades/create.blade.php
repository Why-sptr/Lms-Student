@extends('layouts.master')

@section('content')
<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-xxl">
                
                <!--begin::Toolbar-->
                <div class="d-flex flex-stack mb-6">
                    <div>
                        <h1 class="text-dark fw-bold fs-2x mb-2">Input Nilai Mahasiswa</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('teacher.dashboard') }}" class="text-muted text-hover-primary">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-400 w-5px h-2px"></span>
                            </li>
                            <li class="breadcrumb-item text-muted">
                                <a href="{{ route('teacher.grades.index') }}" class="text-muted text-hover-primary">Nilai Mahasiswa</a>
                            </li>
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-400 w-5px h-2px"></span>
                            </li>
                            <li class="breadcrumb-item text-dark">Input Nilai</li>
                        </ul>
                    </div>
                </div>
                <!--end::Toolbar-->

                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card body-->
                    <div class="card-body">
                        <!--begin::Form-->
                        <form action="{{ route('teacher.grades.store') }}" method="POST" id="kt_form_grade">
                            @csrf
                            
                            <div class="row mb-8">
                                <!--begin::Col-->
                                <div class="col-lg-6">
                                    <!--begin::Input group-->
                                    <div class="mb-8">
                                        <label class="form-label required fw-bold fs-6 mb-2">Mahasiswa</label>
                                        <select name="student_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih mahasiswa">
                                            <option value="">Pilih mahasiswa...</option>
                                            <option value="1">Ahmad Fauzi - 2021001</option>
                                            <option value="2">Dewi Lestari - 2021002</option>
                                            <option value="3">Budi Santoso - 2021003</option>
                                            <option value="4">Siti Aminah - 2021004</option>
                                        </select>
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                    <div class="mb-8">
                                        <label class="form-label required fw-bold fs-6 mb-2">Mata Kuliah</label>
                                        <select name="course_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih mata kuliah">
                                            <option value="">Pilih mata kuliah...</option>
                                            <option value="1">Pemrograman Web Lanjut - TIF301</option>
                                            <option value="2">Basis Data Lanjut - TIF302</option>
                                            <option value="3">Sistem Informasi Manajemen - TIF303</option>
                                        </select>
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                    <div class="mb-8">
                                        <label class="form-label required fw-bold fs-6 mb-2">Jenis Penilaian</label>
                                        <select name="assignment_type" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih jenis penilaian">
                                            <option value="">Pilih jenis penilaian...</option>
                                            <option value="quiz">Kuis</option>
                                            <option value="assignment">Tugas</option>
                                            <option value="midterm">UTS</option>
                                            <option value="final">UAS</option>
                                            <option value="project">Proyek</option>
                                        </select>
                                    </div>
                                    <!--end::Input group-->
                                </div>
                                <!--end::Col-->

                                <!--begin::Col-->
                                <div class="col-lg-6">
                                    <!--begin::Input group-->
                                    <div class="mb-8">
                                        <label class="form-label required fw-bold fs-6 mb-2">Judul Tugas/Kuis</label>
                                        <input type="text" name="assignment_title" class="form-control form-control-solid" placeholder="Contoh: Kuis 1: Dasar-dasar React" />
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                    <div class="mb-8">
                                        <label class="form-label required fw-bold fs-6 mb-2">Tanggal</label>
                                        <input type="date" name="grade_date" class="form-control form-control-solid" value="{{ date('Y-m-d') }}" />
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                    <div class="mb-8">
                                        <label class="form-label required fw-bold fs-6 mb-2">Nilai</label>
                                        <div class="input-group">
                                            <input type="number" name="score" class="form-control form-control-solid" placeholder="0" min="0" max="100" step="0.1" />
                                            <span class="input-group-text fw-bold">/100</span>
                                        </div>
                                        <div class="form-text">Masukkan nilai dari 0-100</div>
                                    </div>
                                    <!--end::Input group-->
                                </div>
                                <!--end::Col-->
                            </div>

                            <!--begin::Input group-->
                            <div class="mb-8">
                                <label class="form-label fw-bold fs-6 mb-2">Feedback</label>
                                <textarea name="feedback" class="form-control form-control-solid" rows="4" placeholder="Berikan feedback untuk mahasiswa..."></textarea>
                                <div class="form-text">Opsional - Masukkan catatan atau feedback untuk mahasiswa</div>
                            </div>
                            <!--end::Input group-->

                            <!--begin::Grade Preview-->
                            <div class="mb-8">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h4 class="fw-bold mb-4">Preview Grade</h4>
                                        <div class="d-flex align-items-center gap-4">
                                            <div class="text-center">
                                                <div class="fs-2x fw-bold text-dark" id="preview_score">-</div>
                                                <div class="text-muted fw-semibold">Nilai</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="fs-2x fw-bold text-primary" id="preview_percentage">-%</div>
                                                <div class="text-muted fw-semibold">Persentase</div>
                                            </div>
                                            <div class="text-center">
                                                <span class="badge badge-light-success fs-2x fw-bold px-5 py-4" id="preview_grade">-</span>
                                                <div class="text-muted fw-semibold mt-2">Grade</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Grade Preview-->

                            <!--begin::Actions-->
                            <div class="d-flex justify-content-end gap-3">
                                <a href="{{ url()->previous() }}" class="btn btn-light fw-bold">Batal</a>
                                <button type="submit" class="btn btn-primary fw-bold">
                                    <i class="ki-duotone ki-check fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Simpan Nilai
                                </button>
                            </div>
                            <!--end::Actions-->
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Card-->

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
    // Initialize Select2
    $('[data-control="select2"]').select2();

    // Grade calculation function
    function calculateGrade(score) {
        if (score >= 90) return { grade: 'A', color: 'success' };
        if (score >= 85) return { grade: 'A-', color: 'success' };
        if (score >= 80) return { grade: 'B+', color: 'primary' };
        if (score >= 75) return { grade: 'B', color: 'primary' };
        if (score >= 70) return { grade: 'B-', color: 'primary' };
        if (score >= 65) return { grade: 'C+', color: 'warning' };
        if (score >= 60) return { grade: 'C', color: 'warning' };
        if (score >= 55) return { grade: 'C-', color: 'warning' };
        if (score >= 50) return { grade: 'D', color: 'danger' };
        return { grade: 'E', color: 'danger' };
    }

    // Update preview when score changes
    $('input[name="score"]').on('input', function() {
        const score = parseFloat($(this).val()) || 0;
        const percentage = score;
        const gradeInfo = calculateGrade(score);
        
        $('#preview_score').text(score);
        $('#preview_percentage').text(percentage + '%');
        $('#preview_grade')
            .text(gradeInfo.grade)
            .removeClass('badge-light-success badge-light-primary badge-light-warning badge-light-danger')
            .addClass('badge-light-' + gradeInfo.color);
    });

    // Form validation
    $('#kt_form_grade').on('submit', function(e) {
        e.preventDefault();
        
        // Basic validation
        let isValid = true;
        const requiredFields = ['student_id', 'course_id', 'assignment_type', 'assignment_title', 'score'];
        
        requiredFields.forEach(field => {
            const input = $(`[name="${field}"]`);
            if (!input.val()) {
                isValid = false;
                input.addClass('is-invalid');
            } else {
                input.removeClass('is-invalid');
            }
        });
        
        if (isValid) {
            // Submit form
            Swal.fire({
                text: "Nilai berhasil disimpan!",
                icon: "success",
                buttonsStyling: false,
                confirmButtonText: "OK",
                customClass: {
                    confirmButton: "btn btn-primary"
                }
            }).then(() => {
                window.location.href = "{{ route('teacher.grades.index') }}";
            });
        } else {
            Swal.fire({
                text: "Mohon lengkapi semua field yang wajib diisi!",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "OK",
                customClass: {
                    confirmButton: "btn btn-primary"
                }
            });
        }
    });
</script>
@endpush
