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
                            {{ isset($role) ? 'Edit Role' : 'Tambah Role Baru' }}
                        </h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">
                            {{ isset($role) ? 'Perbarui informasi role dan permission' : 'Isi formulir di bawah untuk menambahkan role baru' }}
                        </p>
                    </div>
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-light-primary fw-bold">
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
                        <form id="kt_form_role" 
                              action="{{ isset($role) ? route('admin.roles.update', $role->id) : route('admin.roles.store') }}" 
                              method="POST">
                            @csrf
                            @if(isset($role))
                                @method('PUT')
                            @endif
                            
                            <!--begin::Input group - Name-->
                            <div class="fv-row mb-10">
                                <label class="required fw-semibold fs-6 mb-2">Nama Role</label>
                                <input type="text" name="name" 
                                       class="form-control form-control-solid @error('name') is-invalid @enderror" 
                                       placeholder="Masukkan nama role (contoh: Manager, Supervisor)" 
                                       value="{{ old('name', $role->name ?? '') }}" 
                                       required />
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Gunakan format PascalCase untuk nama role</div>
                            </div>
                            <!--end::Input group-->

                            <!--begin::Permissions-->
                            <div class="fv-row mb-10">
                                <label class="fw-semibold fs-6 mb-2">Permissions</label>
                                <select class="form-select form-select-solid" 
                                        name="permissions[]" 
                                        id="kt_select2_permissions" 
                                        data-control="select2" 
                                        data-placeholder="Pilih permissions" 
                                        data-allow-clear="true" 
                                        multiple>
                                    @if(isset($permissions) && $permissions->count() > 0)
                                        @foreach($permissions as $module => $modulePermissions)
                                            <optgroup label="{{ ucfirst($module) }} Management">
                                                @foreach($modulePermissions as $permission)
                                                    <option value="{{ $permission->id }}"
                                                            {{ isset($role) && $role->permissions->contains($permission->id) ? 'selected' : '' }}>
                                                        @php
                                                            $parts = explode('.', $permission->name);
                                                            echo ucfirst($parts[1] ?? $permission->name);
                                                        @endphp
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    @endif
                                </select>
                                <div class="form-text">Pilih satu atau lebih permissions untuk role ini</div>
                                @error('permissions')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <!--end::Permissions-->

                            <!--begin::Actions-->
                            <div class="d-flex justify-content-end pt-10">
                                <a href="{{ route('admin.roles.index') }}" class="btn btn-light me-3">Batal</a>
                                <button type="submit" class="btn btn-primary">
                                    <span class="indicator-label">
                                        {{ isset($role) ? 'Perbarui Role' : 'Simpan Role' }}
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
        // Initialize Select2 for permissions
        $('#kt_select2_permissions').select2({
            placeholder: "Pilih permissions",
            allowClear: true,
            width: '100%',
            closeOnSelect: false,
            templateResult: formatPermission,
            templateSelection: formatPermissionSelection
        });

        // Format permission option in dropdown
        function formatPermission(permission) {
            if (!permission.id) {
                return permission.text;
            }
            
            var $permission = $(
                '<span><i class="ki-duotone ki-shield-tick fs-5 me-2"><span class="path1"></span><span class="path2"></span></i>' + 
                permission.text + 
                '</span>'
            );
            return $permission;
        }

        // Format selected permission
        function formatPermissionSelection(permission) {
            return permission.text;
        }

        // Form submission handling
        $('#kt_form_role').on('submit', function() {
            const submitButton = $(this).find('button[type="submit"]');
            submitButton.attr('data-kt-indicator', 'on');
            submitButton.prop('disabled', true);
        });

        // Auto-hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
</script>
@endpush
