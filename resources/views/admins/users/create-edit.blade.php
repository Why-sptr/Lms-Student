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
                            {{ isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}
                        </h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">
                            {{ isset($user) ? 'Perbarui informasi pengguna' : 'Isi formulir di bawah untuk menambahkan pengguna baru' }}
                        </p>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-light-primary fw-bold">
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
                        <form id="kt_form_user" 
                              action="{{ isset($user) ? route('admin.users.update', ['user' => $user->id, 'type' => $user->user_type ?? 'student']) : route('admin.users.store') }}" 
                              method="POST" 
                              enctype="multipart/form-data">
                            @csrf
                            @if(isset($user))
                                @method('PUT')
                                <input type="hidden" name="type" value="{{ $user->user_type ?? 'student' }}">
                            @endif
                            
                            <div class="row">
                                <!--begin::Col-->
                                <div class="col-md-6">
                                    <!--begin::Avatar Display-->
                                    @if(isset($user) && $user->avatar)
                                    <div class="fv-row mb-7">
                                        <label class="fw-semibold fs-6 mb-2">Foto Profil Saat Ini</label>
                                        <div class="symbol symbol-100px">
                                            <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" />
                                        </div>
                                    </div>
                                    @endif
                                    <!--end::Avatar Display-->

                                    <!--begin::Input group - Name-->
                                    <div class="fv-row mb-7">
                                        <label class="required fw-semibold fs-6 mb-2">Nama Lengkap</label>
                                        <input type="text" name="name" 
                                               class="form-control form-control-solid @error('name') is-invalid @enderror" 
                                               placeholder="Masukkan nama lengkap" 
                                               value="{{ old('name', $user->name ?? '') }}" 
                                               required />
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group - Email-->
                                    <div class="fv-row mb-7">
                                        <label class="required fw-semibold fs-6 mb-2">Email</label>
                                        <input type="email" name="email" 
                                               class="form-control form-control-solid @error('email') is-invalid @enderror" 
                                               placeholder="Masukkan alamat email" 
                                               value="{{ old('email', $user->email ?? '') }}" 
                                               required />
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group - Password-->
                                    <div class="fv-row mb-7">
                                        <label class="{{ isset($user) ? '' : 'required' }} fw-semibold fs-6 mb-2">
                                            {{ isset($user) ? 'Password Baru' : 'Password' }}
                                        </label>
                                        <input type="password" name="password" 
                                               class="form-control form-control-solid @error('password') is-invalid @enderror" 
                                               placeholder="{{ isset($user) ? 'Kosongkan jika tidak ingin mengubah password' : 'Masukkan password (min. 8 karakter)' }}" 
                                               {{ isset($user) ? '' : 'required' }} />
                                        @if(isset($user))
                                            <div class="form-text">Kosongkan jika tidak ingin mengubah password</div>
                                        @endif
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!--end::Input group-->
                                </div>
                                <!--end::Col-->

                                <!--begin::Col-->
                                <div class="col-md-6">
                                    <!--begin::Input group - Role-->
                                    <div class="fv-row mb-7">
                                        <label class="required fw-semibold fs-6 mb-2">Tipe Pengguna</label>
                                        <select name="role" 
                                                class="form-select form-select-solid @error('role') is-invalid @enderror" 
                                                data-control="select2" 
                                                data-placeholder="Pilih tipe pengguna" 
                                                required>
                                            <option value="">Pilih tipe pengguna...</option>
                                            <option value="admin" 
                                                {{ old('role', isset($user) && $user->user_type == 'admin' ? 'admin' : '') == 'admin' ? 'selected' : '' }}>
                                                Admin
                                            </option>
                                            <option value="teacher" 
                                                {{ old('role', isset($user) && $user->user_type == 'teacher' ? 'teacher' : '') == 'teacher' ? 'selected' : '' }}>
                                                Teacher
                                            </option>
                                            <option value="student" 
                                                {{ old('role', isset($user) && $user->user_type == 'student' ? 'student' : '') == 'student' ? 'selected' : '' }}>
                                                User (Student)
                                            </option>
                                        </select>
                                        @error('role')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">
                                            <strong>Admin:</strong> Akses penuh ke sistem<br>
                                            <strong>Teacher:</strong> Dapat mengelola kursus dan tugas<br>
                                            <strong>User:</strong> Mahasiswa yang mengikuti kursus
                                        </div>
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group - NIM/NIP-->
                                    <div class="fv-row mb-7">
                                        <label class="fw-semibold fs-6 mb-2">NIP/NIM</label>
                                        <input type="text" name="nim" 
                                               class="form-control form-control-solid @error('nim') is-invalid @enderror" 
                                               placeholder="Masukkan NIP/NIM (opsional)" 
                                               value="{{ old('nim', $user->nim ?? $user->nip ?? '') }}" />
                                        @error('nim')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group - Avatar-->
                                    <div class="fv-row mb-7">
                                        <label class="fw-semibold fs-6 mb-2">
                                            {{ isset($user) ? 'Foto Profil Baru' : 'Foto Profil' }}
                                        </label>
                                        <input type="file" name="avatar" 
                                               class="form-control form-control-solid @error('avatar') is-invalid @enderror" 
                                               accept="image/*" />
                                        <div class="form-text">
                                            Format: JPG, PNG, GIF. Maksimal 2MB. 
                                            {{ isset($user) ? 'Kosongkan jika tidak ingin mengubah.' : '' }}
                                        </div>
                                        @error('avatar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group - Active Status-->
                                    <div class="fv-row mb-7">
                                        <div class="form-check form-switch form-check-custom form-check-solid">
                                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                                                   value="1" {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="is_active">
                                                Status Aktif
                                            </label>
                                        </div>
                                        <div class="form-text">Nonaktifkan jika pengguna sementara tidak dapat mengakses sistem</div>
                                    </div>
                                    <!--end::Input group-->
                                </div>
                                <!--end::Col-->
                            </div>

                            <!--begin::Actions-->
                            <div class="d-flex justify-content-end pt-10">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-light me-3">Batal</a>
                                <button type="submit" class="btn btn-primary">
                                    <span class="indicator-label">
                                        {{ isset($user) ? 'Perbarui Pengguna' : 'Simpan Pengguna' }}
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
    // Initialize Select2
    $('[data-control="select2"]').select2();

    // Form submission handling
    $('#kt_form_user').on('submit', function() {
        const submitButton = $(this).find('button[type="submit"]');
        submitButton.attr('data-kt-indicator', 'on');
        submitButton.prop('disabled', true);
    });

    // Real-time validation feedback
    $('input[name="email"]').on('blur', function() {
        const email = $(this).val();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (email && !emailRegex.test(email)) {
            $(this).addClass('is-invalid');
            if (!$(this).next('.invalid-feedback').length) {
                $(this).after('<div class="invalid-feedback">Format email tidak valid</div>');
            }
        } else {
            $(this).removeClass('is-invalid');
        }
    });

    $('input[name="password"]').on('input', function() {
        const password = $(this).val();
        const isEdit = {{ isset($user) ? 'true' : 'false' }};
        
        if (!isEdit || (isEdit && password.length > 0)) {
            if (password.length > 0 && password.length < 8) {
                $(this).addClass('is-invalid');
                if (!$(this).next('.invalid-feedback').length && !$(this).next('.form-text').length) {
                    $(this).after('<div class="invalid-feedback">Password minimal 8 karakter</div>');
                }
            } else {
                $(this).removeClass('is-invalid');
            }
        }
    });
</script>
@endpush
