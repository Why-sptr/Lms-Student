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
                        <h1 class="text-dark fw-bold fs-2x mb-2">Manajemen Permission</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">Kelola hak akses sistem</p>
                    </div>
                    <div class="d-flex gap-2">
                        <form action="{{ route('admin.permissions.initialize') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-light-success fw-bold">
                                <i class="ki-duotone ki-loading fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                Inisialisasi Default
                            </button>
                        </form>
                        <a href="{{ route('admin.permissions.create') }}" class="btn btn-dark fw-bold">
                            <i class="ki-duotone ki-plus fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Tambah Permission
                        </a>
                    </div>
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
                            <h3 class="fw-bold m-0">Daftar Permission</h3>
                        </div>
                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Search-->
                        <form method="GET" action="{{ route('admin.permissions.index') }}" class="mb-6">
                            <div class="position-relative w-50">
                                <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4" style="top: 50%; transform: translateY(-50%);">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" name="search" class="form-control form-control-solid ps-12" 
                                       placeholder="Cari permission..." value="{{ request('search') }}" />
                            </div>
                        </form>
                        <!--end::Search-->

                        <!--begin::Table-->
                        @if($permissions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-4">
                                <thead>
                                    <tr class="fw-bold text-muted bg-light">
                                        <th class="ps-4 min-w-50px rounded-start">No</th>
                                        <th class="min-w-200px">Nama Permission</th>
                                        <th class="min-w-150px">Module</th>
                                        <th class="min-w-100px">Action</th>
                                        <th class="min-w-150px">Guard</th>
                                        <th class="min-w-150px text-end rounded-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($permissions as $index => $permission)
                                    @php
                                        $parts = explode('.', $permission->name);
                                        $module = $parts[0] ?? '-';
                                        $action = isset($parts[1]) ? $parts[1] : $permission->name;
                                    @endphp
                                    <tr>
                                        <td class="ps-4">
                                            <span class="text-dark fw-bold d-block fs-6">
                                                {{ $permissions->firstItem() + $index }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="ki-duotone ki-shield-tick fs-2x text-success me-3">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <div class="d-flex flex-column">
                                                    <span class="text-dark fw-bold fs-6">{{ $permission->name }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-light-primary fw-bold">{{ ucfirst($module) }}</span>
                                        </td>
                                        <td>
                                            <span class="text-dark fw-semibold">{{ ucfirst($action) }}</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-light-info">{{ $permission->guard_name }}</span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('admin.permissions.edit', $permission) }}" 
                                               class="btn btn-icon btn-light btn-active-light-primary btn-sm me-1" 
                                               title="Edit">
                                                <i class="ki-duotone ki-pencil fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </a>
                                            <form id="delete-form-{{ $permission->id }}" action="{{ route('admin.permissions.destroy', $permission->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" 
                                                        class="btn btn-icon btn-light-danger btn-active-danger btn-sm btn-delete" 
                                                        data-id="delete-form-{{ $permission->id }}"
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
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!--begin::Pagination-->
                        <div class="d-flex justify-content-between align-items-center flex-wrap pt-5">
                            <div class="fs-6 fw-semibold text-gray-700">
                                Menampilkan {{ $permissions->firstItem() }} sampai {{ $permissions->lastItem() }} dari {{ $permissions->total() }} permission
                            </div>
                            <div>
                                {{ $permissions->links() }}
                            </div>
                        </div>
                        <!--end::Pagination-->
                        @else
                            <div class="text-center py-20">
                                <i class="ki-duotone ki-shield-tick fs-5x text-gray-400 mb-5">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <p class="text-gray-600 fs-4 mb-5">Belum ada permission</p>
                                <form action="{{ route('admin.permissions.initialize') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">
                                        Inisialisasi Default Permissions
                                    </button>
                                </form>
                            </div>
                        @endif
                        <!--end::Table-->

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
