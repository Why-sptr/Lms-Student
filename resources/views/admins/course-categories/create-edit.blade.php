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
                            {{ isset($courseCategory) ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
                        </h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">
                            {{ isset($courseCategory) ? 'Perbarui informasi kategori kursus' : 'Isi formulir di bawah untuk menambahkan kategori baru' }}
                        </p>
                    </div>
                    <a href="{{ route('admin.course-categories.index') }}" class="btn btn-light-primary fw-bold">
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
                        <form id="kt_form_category" 
                              action="{{ isset($courseCategory) ? route('admin.course-categories.update', $courseCategory->id) : route('admin.course-categories.store') }}" 
                              method="POST">
                            @csrf
                            @if(isset($courseCategory))
                                @method('PUT')
                            @endif
                            
                            <!--begin::Input group - Name-->
                            <div class="fv-row mb-10">
                                <label class="required fw-semibold fs-6 mb-2">Nama Kategori</label>
                                <input type="text" name="name" 
                                       class="form-control form-control-solid @error('name') is-invalid @enderror" 
                                       placeholder="Masukkan nama kategori (contoh: Programming, Design, Marketing)" 
                                       value="{{ old('name', $courseCategory->name ?? '') }}" 
                                       required />
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Nama kategori akan otomatis dikonversi menjadi slug</div>
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group - Description-->
                            <div class="fv-row mb-10">
                                <label class="fw-semibold fs-6 mb-2">Deskripsi</label>
                                <textarea name="description" 
                                          class="form-control form-control-solid @error('description') is-invalid @enderror" 
                                          rows="5" 
                                          placeholder="Masukkan deskripsi kategori (opsional)">{{ old('description', $courseCategory->description ?? '') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Deskripsi singkat tentang kategori ini</div>
                            </div>
                            <!--end::Input group-->

                            <!--begin::Actions-->
                            <div class="d-flex justify-content-end pt-10">
                                <a href="{{ route('admin.course-categories.index') }}" class="btn btn-light me-3">Batal</a>
                                <button type="submit" class="btn btn-primary">
                                    <span class="indicator-label">
                                        {{ isset($courseCategory) ? 'Perbarui Kategori' : 'Simpan Kategori' }}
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
        // Form submission handling
        $('#kt_form_category').on('submit', function() {
            const submitButton = $(this).find('button[type="submit"]');
            submitButton.attr('data-kt-indicator', 'on');
            submitButton.prop('disabled', true);
        });
    });
</script>
@endpush
