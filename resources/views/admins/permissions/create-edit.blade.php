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
                            {{ isset($permission) ? 'Edit Permission' : 'Tambah Permission Baru' }}
                        </h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">
                            {{ isset($permission) ? 'Perbarui informasi permission' : 'Isi formulir di bawah untuk menambahkan permission baru' }}
                        </p>
                    </div>
                    <a href="{{ route('admin.permissions.index') }}" class="btn btn-light-primary fw-bold">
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
                        <form id="kt_form_permission" 
                              action="{{ isset($permission) ? route('admin.permissions.update', $permission) : route('admin.permissions.store') }}" 
                              method="POST">
                            @csrf
                            @if(isset($permission))
                                @method('PUT')
                            @endif
                            
                            <!--begin::Input group - Name-->
                            <div class="fv-row mb-10">
                                <label class="required fw-semibold fs-6 mb-2">Nama Permission</label>
                                <input type="text" name="name" 
                                       class="form-control form-control-solid @error('name') is-invalid @enderror" 
                                       placeholder="Masukkan nama permission (contoh: users.view, courses.create)" 
                                       value="{{ old('name', $permission->name ?? '') }}" 
                                       required />
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Gunakan format: <strong>module.action</strong><br>
                                    Contoh: <code>users.view</code>, <code>users.create</code>, <code>users.edit</code>, <code>users.delete</code>
                                </div>
                            </div>
                            <!--end::Input group-->

                            <!--begin::Permission Examples-->
                            <div class="alert alert-primary d-flex align-items-center mb-10">
                                <i class="ki-duotone ki-information-5 fs-2x text-primary me-4">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                </i>
                                <div class="d-flex flex-column">
                                    <h5 class="mb-2">Contoh Format Permission:</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <ul class="mb-0">
                                                <li><code>users.view</code> - Melihat pengguna</li>
                                                <li><code>users.create</code> - Membuat pengguna</li>
                                                <li><code>users.edit</code> - Mengedit pengguna</li>
                                                <li><code>users.delete</code> - Menghapus pengguna</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <ul class="mb-0">
                                                <li><code>courses.view</code> - Melihat kursus</li>
                                                <li><code>grades.create</code> - Membuat nilai</li>
                                                <li><code>assignments.edit</code> - Mengedit tugas</li>
                                                <li><code>certificates.delete</code> - Menghapus sertifikat</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Permission Examples-->

                            <!--begin::Actions-->
                            <div class="d-flex justify-content-end pt-10">
                                <a href="{{ route('admin.permissions.index') }}" class="btn btn-light me-3">Batal</a>
                                <button type="submit" class="btn btn-primary">
                                    <span class="indicator-label">
                                        {{ isset($permission) ? 'Perbarui Permission' : 'Simpan Permission' }}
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
    // Form submission handling
    $('#kt_form_permission').on('submit', function() {
        const submitButton = $(this).find('button[type="submit"]');
        submitButton.attr('data-kt-indicator', 'on');
        submitButton.prop('disabled', true);
    });

    // Real-time validation for permission name format
    $('input[name="name"]').on('blur', function() {
        const value = $(this).val();
        const pattern = /^[a-z]+\.[a-z]+$/;
        
        if (value && !pattern.test(value)) {
            $(this).addClass('is-invalid');
            if (!$(this).next('.invalid-feedback').length) {
                $(this).after('<div class="invalid-feedback">Format harus: module.action (contoh: users.view)</div>');
            }
        } else {
            $(this).removeClass('is-invalid');
            $(this).siblings('.invalid-feedback').not('.text-muted').remove();
        }
    });
</script>
@endpush
