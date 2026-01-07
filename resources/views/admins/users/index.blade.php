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
                        <h1 class="text-dark fw-bold fs-2x mb-2">Manajemen Pengguna</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">Kelola akun dan hak akses pengguna sistem</p>
                    </div>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-dark fw-bold">
                        <i class="ki-duotone ki-user-tick fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                            <span class="path3"></span>
                        </i>
                        Tambah Pengguna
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
                            <h3 class="fw-bold m-0">Daftar Pengguna</h3>
                        </div>
                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Search and Filter-->
                        <form id="filter_form" method="GET" action="{{ route('admin.users.index') }}">
                            <div class="d-flex justify-content-between align-items-center mb-6 gap-3">
                                <!--begin::Search-->
                                <div class="position-relative flex-grow-1 w-100">
                                    <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4" style="top: 50%; transform: translateY(-50%);">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" name="search" class="form-control form-control-solid ps-12" 
                                           placeholder="Cari nama, email, atau NIM..." id="search_input" 
                                           value="{{ request('search') }}" />
                                </div>
                                <!--end::Search-->

                                <!--begin::Role Filter-->
                                <select name="role" class="form-select form-select-solid fw-bold w-100" 
                                        data-control="select2" data-placeholder="Semua Tipe" 
                                        data-hide-search="true" style="max-width: 200px;" 
                                        onchange="this.form.submit()">
                                    <option value="">Semua Tipe</option>
                                    <option value="Admin" {{ request('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="Teacher" {{ request('role') == 'Teacher' ? 'selected' : '' }}>Teacher</option>
                                    <option value="Student" {{ request('role') == 'Student' ? 'selected' : '' }}>User</option>
                                </select>
                                <!--end::Role Filter-->

                                <!--begin::Status Filter-->
                                <select name="status" class="form-select form-select-solid fw-bold w-100" 
                                        data-control="select2" data-placeholder="Semua Status" 
                                        data-hide-search="true" style="max-width: 200px;"
                                        onchange="this.form.submit()">
                                    <option value="">Semua Status</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                                <!--end::Status Filter-->
                            </div>
                        </form>
                        <!--end::Search and Filter-->

                        <!--begin::Table-->
                        <div class="table-responsive">
                            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_users">
                                <!--begin::Table head-->
                                <thead>
                                    <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                        <th class="min-w-200px">Nama</th>
                                        <th class="min-w-200px">Email</th>
                                        <th class="min-w-125px">Tipe Pengguna</th>
                                        <th class="min-w-150px">NIP/NIM</th>
                                        <th class="min-w-100px text-center">Status</th>
                                        <th class="min-w-100px text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody class="text-gray-600 fw-semibold" id="users_table_body">
                                    @forelse($users as $user)
                                    <tr data-user-id="{{ $user->id }}" data-user-type="{{ $user->user_type }}">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-45px me-3">
                                                    @if($user->avatar)
                                                        <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" />
                                                    @else
                                                        <div class="symbol-label bg-light-{{ $user->role_color }}">
                                                            <span class="text-{{ $user->role_color }} fw-bold fs-5">
                                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="d-flex justify-content-start flex-column">
                                                    <a href="{{ route('admin.users.edit', ['user' => $user->id, 'type' => $user->user_type]) }}" 
                                                       class="text-dark fw-bold text-hover-primary fs-6">{{ $user->name }}</a>
                                                    <span class="text-muted fw-semibold text-muted d-block fs-7">{{ ucfirst($user->source_table) }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-gray-700 fw-semibold d-block">{{ $user->email }}</span>
                                        </td>
                                        <td>
                                            @if($user->role_name === 'Admin')
                                                <span class="badge badge-danger fs-6 fw-bold">Admin</span>
                                            @elseif($user->role_name === 'Teacher')
                                                <span class="badge badge-dark fs-6 fw-bold">Teacher</span>
                                            @else
                                                <span class="badge badge-primary fs-6 fw-bold">User</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="text-gray-700 fw-semibold">{{ $user->identifier ?? '-' }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-light-{{ $user->is_active ? 'success' : 'danger' }} fs-7 fw-bold status-badge" 
                                                  data-user-id="{{ $user->id }}"
                                                  data-user-type="{{ $user->user_type }}"
                                                  style="cursor: pointer;">
                                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="{{ route('admin.users.edit', ['user' => $user->id, 'type' => $user->user_type]) }}" 
                                                   class="btn btn-icon btn-light btn-active-light-primary btn-sm" 
                                                   title="Edit">
                                                    <i class="ki-duotone ki-pencil fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-icon btn-light-danger btn-active-danger btn-sm btn-delete" 
                                                        data-user-id="{{ $user->id }}"
                                                        data-user-type="{{ $user->user_type }}"
                                                        data-user-name="{{ $user->name }}"
                                                        title="Hapus">
                                                    <i class="ki-duotone ki-trash fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                        <span class="path3"></span>
                                                        <span class="path4"></span>
                                                        <span class="path5"></span>
                                                    </i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-10">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="ki-duotone ki-user fs-5x text-gray-400 mb-5">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <span class="text-gray-600 fs-4">Tidak ada pengguna ditemukan</span>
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
                        @if($users->hasPages())
                        <div class="d-flex justify-content-between align-items-center flex-wrap pt-6">
                            <div class="fs-6 fw-semibold text-gray-700">
                                Menampilkan {{ $users->firstItem() }} sampai {{ $users->lastItem() }} dari {{ $users->total() }} pengguna
                            </div>
                            {{ $users->links() }}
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
    // Initialize Select2
    $('[data-control="select2"]').select2();

    // Search functionality with debounce
    let searchTimeout;
    $('#search_input').on('keyup', function() {
        clearTimeout(searchTimeout);
        const form = $(this).closest('form');
        
        searchTimeout = setTimeout(function() {
            form.submit();
        }, 500);
    });

    // Delete confirmation
    $('.btn-delete').on('click', function() {
        const userId = $(this).data('user-id');
        const userType = $(this).data('user-type');
        const userName = $(this).data('user-name');
        
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: `Apakah Anda yakin ingin menghapus pengguna "${userName}"?`,
            icon: "warning",
            showCancelButton: true,
            buttonsStyling: false,
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal",
            customClass: {
                confirmButton: "btn btn-danger",
                cancelButton: "btn btn-light"
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Create form and submit
                const form = $('<form>', {
                    'method': 'POST',
                    'action': `/admin/users/${userId}?type=${userType}`
                });
                
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': '_token',
                    'value': '{{ csrf_token() }}'
                }));
                
                form.append($('<input>', {
                    'type': 'hidden',
                    'name': '_method',
                    'value': 'DELETE'
                }));
                
                $('body').append(form);
                form.submit();
            }
        });
    });

    // Toggle status
    $('.status-badge').on('click', function() {
        const userId = $(this).data('user-id');
        const userType = $(this).data('user-type');
        const badge = $(this);
        
        $.ajax({
            url: `/admin/users/${userId}/toggle-status?type=${userType}`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Update badge
                    if (response.is_active) {
                        badge.removeClass('badge-light-danger').addClass('badge-light-success');
                        badge.text('Aktif');
                    } else {
                        badge.removeClass('badge-light-success').addClass('badge-light-danger');
                        badge.text('Nonaktif');
                    }
                    
                    Swal.fire({
                        text: response.message,
                        icon: "success",
                        buttonsStyling: false,
                        confirmButtonText: "OK",
                        customClass: {
                            confirmButton: "btn btn-primary"
                        },
                        timer: 2000
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    text: "Gagal mengubah status pengguna",
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "OK",
                    customClass: {
                        confirmButton: "btn btn-danger"
                    }
                });
            }
        });
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
</script>
@endpush
