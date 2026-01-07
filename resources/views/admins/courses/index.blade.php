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
                        <h1 class="text-dark fw-bold fs-2x mb-2">Manajemen Kursus</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">Kelola semua kursus</p>
                    </div>
                    <a href="{{ route('admin.courses.create') }}" class="btn btn-dark fw-bold">
                        <i class="ki-duotone ki-plus fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Tambah Kursus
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
                            <h3 class="fw-bold m-0">Daftar Kursus</h3>
                        </div>
                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Filters-->
                        <form method="GET" action="{{ route('admin.courses.index') }}" class="mb-6">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" name="search" class="form-control form-control-solid" 
                                           placeholder="Cari kursus..." value="{{ request('search') }}" />
                                </div>
                                <div class="col-md-2">
                                    <select name="category" class="form-select form-select-solid">
                                        <option value="">Semua Kategori</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="level" class="form-select form-select-solid">
                                        <option value="">Semua Level</option>
                                        <option value="BEGINNER" {{ request('level') == 'BEGINNER' ? 'selected' : '' }}>Beginner</option>
                                        <option value="INTERMEDIATE" {{ request('level') == 'INTERMEDIATE' ? 'selected' : '' }}>Intermediate</option>
                                        <option value="ADVANCED" {{ request('level') == 'ADVANCED' ? 'selected' : '' }}>Advanced</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="status" class="form-select form-select-solid">
                                        <option value="">Semua Status</option>
                                        <option value="DRAFT" {{ request('status') == 'DRAFT' ? 'selected' : '' }}>Draft</option>
                                        <option value="PUBLISHED" {{ request('status') == 'PUBLISHED' ? 'selected' : '' }}>Published</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                                </div>
                            </div>
                        </form>
                        <!--end::Filters-->

                        <!--begin::Table-->
                        <div class="table-responsive">
                            <table class="table align-middle table-row-dashed fs-6 gy-5">
                                <!--begin::Table head-->
                                <thead>
                                    <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                        <th class="min-w-50px">No</th>
                                        <th class="min-w-300px">Kursus</th>
                                        <th class="min-w-150px">Kategori</th>
                                        <th class="min-w-100px">Level</th>
                                        <th class="min-w-100px">Status</th>
                                        <th class="min-w-150px">Dibuat Oleh</th>
                                        <th class="min-w-100px text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody class="text-gray-600 fw-semibold">
                                    @forelse($courses as $index => $course)
                                    <tr>
                                        <td>{{ $courses->firstItem() + $index }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50px me-3">
                                                    @if($course->thumbnail)
                                                        <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" style="width: 100px; height: 50px; object-fit: cover;" />
                                                    @else
                                                        <div class="symbol-label bg-light-primary">
                                                            <i class="ki-duotone ki-book-open fs-2x text-primary">
                                                                <span class="path1"></span>
                                                                <span class="path2"></span>
                                                            </i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <a href="{{ route('admin.courses.edit', $course->id) }}" 
                                                       class="text-dark fw-bold text-hover-primary fs-6 mb-1">{{ $course->title }}</a>
                                                    <span class="text-gray-400 fs-7">{{ Str::limit($course->description, 50) }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-light-primary">{{ $course->category->name ?? '-' }}</span>
                                        </td>
                                        <td>
                                            @if($course->level == 'BEGINNER')
                                                <span class="badge badge-light-success">Beginner</span>
                                            @elseif($course->level == 'INTERMEDIATE')
                                                <span class="badge badge-light-warning">Intermediate</span>
                                            @else
                                                <span class="badge badge-light-danger">Advanced</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($course->status == 'PUBLISHED')
                                                <span class="badge badge-light-success">Published</span>
                                            @else
                                                <span class="badge badge-light-secondary">Draft</span>
                                            @endif
                                        </td>
                                        <td>{{ optional($course->creator)->name ?? '-' }}</td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="{{ route('admin.courses.edit', $course->id) }}" 
                                                   class="btn btn-icon btn-light btn-active-light-primary btn-sm" 
                                                   title="Edit">
                                                    <i class="ki-duotone ki-pencil fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                </a>
                                                <form id="delete-form-{{ $course->id }}" 
                                                      action="{{ route('admin.courses.destroy', $course->id) }}" 
                                                      method="POST" 
                                                      style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" 
                                                            class="btn btn-icon btn-light-danger btn-active-danger btn-sm btn-delete" 
                                                            data-id="delete-form-{{ $course->id }}"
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
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-10">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="ki-duotone ki-book-open fs-5x text-gray-400 mb-5">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <span class="text-gray-600 fs-4">Tidak ada kursus ditemukan</span>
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
                        @if($courses->hasPages())
                        <div class="d-flex justify-content-between align-items-center flex-wrap pt-6">
                            <div class="fs-6 fw-semibold text-gray-700">
                                Menampilkan {{ $courses->firstItem() }} sampai {{ $courses->lastItem() }} dari {{ $courses->total() }} kursus
                            </div>
                            {{ $courses->links() }}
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
