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
                        <h1 class="text-dark fw-bold fs-2x mb-2">Kelas Kursus</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">Kelola kelas untuk setiap kursus</p>
                    </div>
                    <a href="{{ route('admin.course-classes.create') }}" class="btn btn-dark fw-bold">
                        <i class="ki-duotone ki-plus fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Tambah Kelas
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
                            <h3 class="fw-bold m-0">Daftar Kelas</h3>
                        </div>
                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Filters-->
                        <form method="GET" action="{{ route('admin.course-classes.index') }}" class="mb-6">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <select name="course_id" class="form-select" data-control="select2" data-placeholder="Filter Kursus">
                                        <option value="">Semua Kursus</option>
                                        @foreach($courses as $c)
                                            <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>{{ $c->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select name="teacher_id" class="form-select" data-control="select2" data-placeholder="Filter Pengajar">
                                        <option value="">Semua Pengajar</option>
                                        @foreach($teachers as $t)
                                            <option value="{{ $t->id }}" {{ request('teacher_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 d-flex gap-2">
                                    <button type="submit" class="btn btn-light-primary flex-grow-1">
                                        <i class="ki-duotone ki-magnifier fs-3 me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filter
                                    </button>
                                    <a href="{{ route('admin.course-classes.index') }}" class="btn btn-light-secondary">
                                        <i class="ki-duotone ki-arrows-circle fs-3">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                        <!--end::Filters-->

                        <!--begin::Table-->
                        <div class="table-responsive">
                            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_classes">
                                <!--begin::Table head-->
                                <thead>
                                    <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                        <th class="min-w-50px">No</th>
                                        <th class="min-w-180px">Judul Kelas</th>
                                        <th class="min-w-150px">Kursus</th>
                                        <th class="min-w-150px">Pengajar</th>
                                        <th class="min-w-100px">Kapasitas</th>
                                        <th class="min-w-100px">Status</th>
                                        <th class="min-w-150px">Periode</th>
                                        <th class="min-w-120px">Dibuat</th>
                                        <th class="min-w-100px text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody class="text-gray-600 fw-semibold">
                                    @forelse($classes as $index => $cls)
                                    <tr>
                                        <td>
                                            <span class="text-dark fw-bold">{{ $classes->firstItem() + $index }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-45px me-3">
                                                    <div class="symbol-label bg-light-info">
                                                        <i class="ki-duotone ki-book fs-2x text-info">
                                                            <span class="path1"></span>
                                                            <span class="path2"></span>
                                                        </i>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-start flex-column">
                                                    <a href="{{ route('admin.course-classes.edit', $cls->id) }}" 
                                                       class="text-dark fw-bold text-hover-primary fs-6">{{ $cls->title }}</a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-light-primary fs-7 fw-bold">{{ $cls->course->title ?? '-' }}</span>
                                        </td>
                                        <td>
                                            <span class="text-gray-700">{{ $cls->teacher->name ?? '-' }}</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-light-warning fs-7 fw-bold">{{ $cls->max_student ?? '-' }}</span>
                                        </td>
                                        <td>
                                            @php($badge = $cls->status === \App\Models\CourseClass::STATUS_ACTIVE ? 'badge-light-success' : 'badge-light-danger')
                                            <span class="badge {{ $badge }} fs-7 fw-bold">{{ ucfirst(strtolower($cls->status)) }}</span>
                                        </td>
                                        <td>
                                            <span class="text-gray-700">
                                                @if($cls->start_date)
                                                    {{ \Carbon\Carbon::parse($cls->start_date)->format('d M Y') }} -
                                                    {{ $cls->end_date ? \Carbon\Carbon::parse($cls->end_date)->format('d M Y') : '-' }}
                                                @else
                                                    -
                                                @endif
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-gray-700">{{ $cls->created_at->format('d M Y') }}</span>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="{{ route('admin.course-classes.edit', $cls->id) }}" 
                                                   class="btn btn-icon btn-light btn-active-light-primary btn-sm" 
                                                   title="Edit">
                                                    <i class="ki-duotone ki-pencil fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                </a>
                                                <form id="delete-form-{{ $cls->id }}" 
                                                      action="{{ route('admin.course-classes.destroy', $cls->id) }}" 
                                                      method="POST" 
                                                      style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" 
                                                            class="btn btn-icon btn-light-danger btn-active-danger btn-sm btn-delete" 
                                                            data-id="delete-form-{{ $cls->id }}"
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
                                        <td colspan="9" class="text-center py-10">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="ki-duotone ki-presentation-chart-2 fs-5x text-gray-400 mb-5">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <span class="text-gray-600 fs-4">Tidak ada kelas ditemukan</span>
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
                        @if($classes->hasPages())
                        <div class="d-flex justify-content-between align-items-center flex-wrap pt-6">
                            <div class="fs-6 fw-semibold text-gray-700">
                                Menampilkan {{ $classes->firstItem() }} sampai {{ $classes->lastItem() }} dari {{ $classes->total() }} kelas
                            </div>
                            {{ $classes->links() }}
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
        // Select2 initialization
        $('[data-control="select2"]').select2({
            allowClear: true,
            placeholder: "Pilih opsi..."
        });

        // Auto-hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);

        // Delete button handler
        $(document).on('click', '.btn-delete', function(e) {
            e.preventDefault();
            const formId = $(this).data('id');
            
            Swal.fire({
                title: 'Hapus Kelas?',
                text: 'Tindakan ini tidak dapat dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        });
    });
</script>
@endpush