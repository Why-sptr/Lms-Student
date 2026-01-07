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
                <div class="d-flex justify-content-between align-items-center mb-8">
                    <div>
                        <h1 class="text-dark fw-bold fs-2x mb-2">
                            {{ isset($courseClass) ? 'Edit Kelas Kursus' : 'Tambah Kelas Kursus Baru' }}
                        </h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">
                            {{ isset($courseClass) ? 'Perbarui informasi kelas kursus' : 'Isi formulir di bawah untuk menambahkan kelas kursus baru' }}
                        </p>
                    </div>
                    <a href="{{ route('admin.course-classes.index') }}" class="btn btn-light-primary fw-bold">
                        <i class="ki-duotone ki-arrow-left fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Kembali
                    </a>
                </div>
                <!--end::Header-->

                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card body-->
                    <div class="card-body p-10">
                        <form id="kt_form_class" 
                              action="{{ isset($courseClass) ? route('admin.course-classes.update', $courseClass->id) : route('admin.course-classes.store') }}" 
                              method="POST">
                            @csrf
                            @if(isset($courseClass))
                                @method('PUT')
                            @endif
                            
                            <!--begin::Input group - Course-->
                            <div class="fv-row mb-10">
                                <label class="required fw-semibold fs-6 mb-2">Kursus</label>
                                <select name="course_id" 
                                        class="form-select form-select-solid @error('course_id') is-invalid @enderror" 
                                        data-control="select2" 
                                        data-placeholder="Pilih kursus" 
                                        required>
                                    <option value="">Pilih Kursus</option>
                                    @foreach($courses as $c)
                                        <option value="{{ $c->id }}" {{ old('course_id', $courseClass->course_id ?? '') == $c->id ? 'selected' : '' }}>{{ $c->title }}</option>
                                    @endforeach
                                </select>
                                @error('course_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Pilih kursus yang ingin dibuat kelasnya</div>
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group - Title-->
                            <div class="fv-row mb-10">
                                <label class="required fw-semibold fs-6 mb-2">Judul Kelas</label>
                                <input type="text" name="title" 
                                       class="form-control form-control-solid @error('title') is-invalid @enderror" 
                                       placeholder="Contoh: Kelas A, Kelas Pagi, Shift 1" 
                                       value="{{ old('title', $courseClass->title ?? '') }}" 
                                       required />
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Nama unik untuk membedakan kelas-kelas dalam kursus yang sama</div>
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group - Teacher-->
                            <div class="fv-row mb-10">
                                <label class="fw-semibold fs-6 mb-2">Pengajar</label>
                                <select name="teacher_id" 
                                        class="form-select form-select-solid @error('teacher_id') is-invalid @enderror" 
                                        data-control="select2" 
                                        data-placeholder="Pilih pengajar (opsional)">
                                    <option value="">Tanpa Pengajar</option>
                                    @foreach($teachers as $t)
                                        <option value="{{ $t->id }}" {{ old('teacher_id', $courseClass->teacher_id ?? '') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                    @endforeach
                                </select>
                                @error('teacher_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Pengajar yang akan mengelola kelas ini (opsional)</div>
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group - Description-->
                            <div class="fv-row mb-10">
                                <label class="fw-semibold fs-6 mb-2">Deskripsi</label>
                                <textarea name="description" 
                                          class="form-control form-control-solid @error('description') is-invalid @enderror" 
                                          rows="4" 
                                          placeholder="Masukkan deskripsi kelas (opsional)">{{ old('description', $courseClass->description ?? '') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Deskripsi singkat tentang kelas ini</div>
                            </div>
                            <!--end::Input group-->

                            <!--begin::Row-->
                            <div class="row mb-10">
                                <!--begin::Input group - Max Student-->
                                <div class="col-md-6 fv-row">
                                    <label class="fw-semibold fs-6 mb-2">Kapasitas Maksimal Siswa</label>
                                    <input type="number" name="max_student" 
                                           min="1" 
                                           class="form-control form-control-solid @error('max_student') is-invalid @enderror" 
                                           placeholder="Contoh: 30" 
                                           value="{{ old('max_student', $courseClass->max_student ?? '') }}" />
                                    @error('max_student')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <!--end::Input group-->

                                <!--begin::Input group - Status-->
                                <div class="col-md-6 fv-row">
                                    <label class="required fw-semibold fs-6 mb-2">Status</label>
                                    @php($statuses = [\App\Models\CourseClass::STATUS_ACTIVE => 'Aktif', \App\Models\CourseClass::STATUS_INACTIVE => 'Nonaktif'])
                                    <select name="status" 
                                            class="form-select form-select-solid @error('status') is-invalid @enderror" 
                                            required>
                                        @foreach($statuses as $val => $label)
                                            <option value="{{ $val }}" {{ old('status', $courseClass->status ?? \App\Models\CourseClass::STATUS_ACTIVE) == $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <!--end::Input group-->
                            </div>
                            <!--end::Row-->

                            <!--begin::Row-->
                            <div class="row mb-10">
                                <!--begin::Input group - Start Date-->
                                <div class="col-md-6 fv-row">
                                    <label class="fw-semibold fs-6 mb-2">Tanggal Mulai</label>
                                    <input type="date" name="start_date" 
                                           class="form-control form-control-solid @error('start_date') is-invalid @enderror" 
                                           value="{{ old('start_date', isset($courseClass) && $courseClass->start_date ? \Carbon\Carbon::parse($courseClass->start_date)->format('Y-m-d') : '') }}" />
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <!--end::Input group-->

                                <!--begin::Input group - End Date-->
                                <div class="col-md-6 fv-row">
                                    <label class="fw-semibold fs-6 mb-2">Tanggal Selesai</label>
                                    <input type="date" name="end_date" 
                                           class="form-control form-control-solid @error('end_date') is-invalid @enderror" 
                                           value="{{ old('end_date', isset($courseClass) && $courseClass->end_date ? \Carbon\Carbon::parse($courseClass->end_date)->format('Y-m-d') : '') }}" />
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <!--end::Input group-->
                            </div>
                            <!--end::Row-->

                            <!--begin::Actions-->
                            <div class="d-flex justify-content-end pt-10">
                                <a href="{{ route('admin.course-classes.index') }}" class="btn btn-light me-3">Batal</a>
                                <button type="submit" class="btn btn-primary">
                                    <span class="indicator-label">
                                        {{ isset($courseClass) ? 'Perbarui Kelas' : 'Simpan Kelas' }}
                                    </span>
                                    <span class="indicator-progress">Menyimpan... 
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                            </div>
                            <!--end::Actions-->
                        </form>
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
    $(document).ready(function() {
        // Select2 initialization
        $('[data-control="select2"]').select2({
            allowClear: true,
            placeholder: "Pilih opsi..."
        });

        // Form submission handling
        $('#kt_form_class').on('submit', function() {
            const submitButton = $(this).find('button[type="submit"]');
            submitButton.attr('data-kt-indicator', 'on');
            submitButton.prop('disabled', true);
        });
    });
</script>
@endpush