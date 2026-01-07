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
                        <h1 class="text-dark fw-bold fs-2x mb-2">Manajemen Role</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">Kelola role dan hak akses pengguna</p>
                    </div>
                    <a href="{{ route('admin.roles.create') }}" class="btn btn-dark fw-bold">
                        <i class="ki-duotone ki-plus fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Tambah Role
                    </a>
                </div>
                <!--end::Header-->

                @if(session('success'))
                <div class="alert alert-success d-flex align-items-center mb-8">
                    <i class="ki-duotone ki-check-circle fs-2x text-success me-4">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    <div class="d-flex flex-column">
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger d-flex align-items-center mb-8">
                    <i class="ki-duotone ki-cross-circle fs-2x text-danger me-4">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    <div class="d-flex flex-column">
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
                @endif

                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card header-->
                    <div class="card-header border-0 pt-6">
                        <div class="card-title">
                            <h3 class="fw-bold m-0">Daftar Role</h3>
                        </div>
                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Search-->
                        <form method="GET" action="{{ route('admin.roles.index') }}" class="mb-6">
                            <div class="position-relative w-50">
                                <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4" style="top: 50%; transform: translateY(-50%);">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" name="search" class="form-control form-control-solid ps-12" 
                                       placeholder="Cari role..." value="{{ request('search') }}" />
                            </div>
                        </form>
                        <!--end::Search-->

                        <!--begin::Table-->
                        <div class="table-responsive">
                            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_roles">
                                <!--begin::Table head-->
                                <thead>
                                    <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                        <th class="min-w-200px">Nama Role</th>
                                        <th class="min-w-150px">Jumlah Permission</th>
                                        <th class="min-w-150px">Tanggal Dibuat</th>
                                        <th class="min-w-100px text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody class="text-gray-600 fw-semibold">
                                    @forelse($roles as $role)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-45px me-3">
                                                    <div class="symbol-label bg-light-primary">
                                                        <i class="ki-duotone ki-shield-tick fs-2x text-primary">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                        </i>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start flex-column">
                                                    <a href="{{ route('admin.roles.edit', $role->id) }}" 
                                                       class="text-dark fw-bold text-hover-primary fs-6">{{ $role->name }}</a>
                                                    @if(in_array($role->name, ['Admin', 'Teacher', 'Student']))
                                                        <span class="badge badge-light-info fs-8 fw-bold mt-1">System Role</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-light-success fs-6 fw-bold">
                                                {{ $role->permissions_count }} Permissions
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-gray-700">{{ $role->created_at->format('d M Y') }}</span>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="{{ route('admin.roles.edit', $role->id) }}" 
                                                   class="btn btn-icon btn-light btn-active-light-primary btn-sm" 
                                                   title="Edit">
                                                    <i class="ki-duotone ki-pencil fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                </a>
                                                @if(!in_array($role->name, ['Admin', 'Teacher', 'Student']))
                                                <form id="delete-form-{{ $role->id }}" action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" 
                                                            class="btn btn-icon btn-light-danger btn-active-danger btn-sm btn-delete" 
                                                            data-id="delete-form-{{ $role->id }}"
                                                            title="Hapus">
                                                        <i class="ki-duotone ki-trash fs-2">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                            <span class="path3"></span>
                                                            <span class="path4"></span>
                                                            <span class="path5"></span>
                                                        </i>
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-10">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="ki-duotone ki-shield-tick fs-5x text-gray-400 mb-5">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <span class="text-gray-600 fs-4">Tidak ada role ditemukan</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                                <!--end::Table body-->
                            </table>
                        </div>
                        <!--end::Table-->

                        <!--begin::Pagination-->
                        @if($roles->hasPages())
                        <div class="d-flex justify-content-between align-items-center flex-wrap pt-6">
                            <div class="fs-6 fw-semibold text-gray-700">
                                Menampilkan {{ $roles->firstItem() }} sampai {{ $roles->lastItem() }} dari {{ $roles->total() }} role
                            </div>
                            {{ $roles->links() }}
                        </div>
                        @endif
                        <!--end::Pagination-->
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
        // Auto-hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
</script>
@endpush
