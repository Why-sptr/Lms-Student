@extends('layouts.master')

@section('content')
<div class="app-main flex-column flex-row-fluid mt-5" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="d-flex justify-content-between align-items-center mb-8">
                    <div>
                        <h1 class="text-dark fw-bold fs-2x mb-2">Manajemen Materi</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">Kelola semua materi pembelajaran Anda</p>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success d-flex align-items-center mb-8">
                        <i class="ki-duotone ki-check-circle fs-2x text-success me-4"><span class="path1"></span><span class="path2"></span></i>
                        <div class="d-flex flex-column"><span>{{ session('success') }}</span></div>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger d-flex align-items-center mb-8">
                        <i class="ki-duotone ki-cross-circle fs-2x text-danger me-4"><span class="path1"></span><span class="path2"></span></i>
                        <div class="d-flex flex-column"><span>{{ session('error') }}</span></div>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header border-0 pt-6">
                        <div class="card-title"><h3 class="fw-bold m-0">Daftar Materi</h3></div>
                    </div>
                    <div class="card-body py-4">
                        <form method="GET" action="{{ route('teacher.materials.index') }}" class="mb-6">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" name="search" class="form-control form-control-solid" placeholder="Cari materi..." value="{{ request('search') }}" />
                                </div>
                                <div class="col-md-4">
                                    <select name="class" class="form-select form-select-solid" data-control="select2" data-placeholder="Semua Kelas">
                                        <option value="">Semua Kelas</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}" {{ request('class') == $class->id ? 'selected' : '' }}>
                                                {{ $class->course->title ?? '-' }} - {{ $class->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="published" class="form-select form-select-solid">
                                        <option value="">Semua Status</option>
                                        <option value="1" {{ request('published') === '1' ? 'selected' : '' }}>Published</option>
                                        <option value="0" {{ request('published') === '0' ? 'selected' : '' }}>Draft</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table align-middle table-row-dashed fs-6 gy-5">
                                <thead>
                                    <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                        <th class="min-w-50px">No</th>
                                        <th class="min-w-300px">Materi</th>
                                        <th class="min-w-200px">Kelas</th>
                                        <th class="min-w-100px">Urutan</th>
                                        <th class="min-w-100px">Publikasi</th>
                                        <th class="min-w-100px text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-600 fw-semibold">
                                    @forelse($modules as $index => $module)
                                        <tr>
                                            <td>{{ $modules->firstItem() + $index }}</td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <a href="{{ route('teacher.materials.edit', $module->id) }}" class="text-dark fw-bold text-hover-primary fs-6 mb-1">{{ $module->title }}</a>
                                                    <span class="text-gray-400 fs-7">{{ $module->type }}</span>
                                                </div>
                                            </td>
                                            <td>{{ ($module->courseClass->course->title ?? '-') . ' - ' . ($module->courseClass->title ?? '-') }}</td>
                                            <td>{{ $module->order_no }}</td>
                                            <td>
                                                @if($module->is_published)
                                                    <span class="badge badge-light-success">Published</span>
                                                @else
                                                    <span class="badge badge-light-secondary">Draft</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <a href="{{ route('teacher.materials.edit', $module->id) }}" class="btn btn-icon btn-light btn-active-light-primary btn-sm" title="Edit">
                                                        <i class="ki-duotone ki-pencil fs-2"><span class="path1"></span><span class="path2"></span></i>
                                                    </a>
                                                    <form id="delete-form-{{ $module->id }}" action="{{ route('teacher.materials.destroy', $module->id) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-icon btn-light-danger btn-active-danger btn-sm btn-delete" data-id="delete-form-{{ $module->id }}" title="Hapus">
                                                            <i class="ki-duotone ki-trash fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-10">
                                                <div class="d-flex flex-column align-items-center">
                                                    <i class="ki-duotone ki-folder fs-5x text-gray-400 mb-5"><span class="path1"></span><span class="path2"></span></i>
                                                    <span class="text-gray-600 fs-4">Tidak ada materi ditemukan</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($modules->hasPages())
                        <div class="d-flex justify-content-between align-items-center flex-wrap pt-6">
                            <div class="fs-6 fw-semibold text-gray-700">Menampilkan {{ $modules->firstItem() }} sampai {{ $modules->lastItem() }} dari {{ $modules->total() }} materi</div>
                            {{ $modules->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function(){
        $('[data-control="select2"]').select2({ allowClear:true, placeholder: function(){ return $(this).data('placeholder'); } });
        
        $('.btn-delete').click(function() {
            var formId = $(this).data('id');
            Swal.fire({
                text: "Apakah Anda yakin ingin menghapus materi ini?",
                icon: "warning",
                showCancelButton: true,
                buttonsStyling: false,
                confirmButtonText: "Ya, hapus!",
                cancelButtonText: "Batal",
                customClass: {
                    confirmButton: "btn btn-danger",
                    cancelButton: "btn btn-secondary"
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        });
    });
</script>
@endpush
