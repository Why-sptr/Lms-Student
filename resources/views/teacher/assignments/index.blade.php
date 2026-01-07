@extends('layouts.master')

@section('content')
<div class="app-main flex-column flex-row-fluid mt-5" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="d-flex justify-content-between align-items-center mb-8">
                    <div>
                        <h1 class="text-dark fw-bold fs-2x mb-2">Manajemen Tugas</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">Kelola semua tugas/kuis pembelajaran Anda</p>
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
                        <div class="card-title"><h3 class="fw-bold m-0">Daftar Tugas</h3></div>
                    </div>
                    <div class="card-body py-4">
                        <form method="GET" action="{{ route('teacher.assignments.index') }}" class="mb-6">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" name="search" class="form-control form-control-solid" placeholder="Cari tugas..." value="{{ request('search') }}" />
                                </div>
                                <div class="col-md-3">
                                    <select name="class" class="form-select form-select-solid" data-control="select2" data-placeholder="Semua Kelas">
                                        <option value="">Semua Kelas</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}" {{ request('class') == $class->id ? 'selected' : '' }}>
                                                {{ optional($class->course)->title ?? '-' }} - {{ $class->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="type" class="form-select form-select-solid">
                                        <option value="">Semua Tipe</option>
                                        <option value="ASSIGNMENT" {{ request('type') == 'ASSIGNMENT' ? 'selected' : '' }}>Assignment</option>
                                        <option value="QUIZ" {{ request('type') == 'QUIZ' ? 'selected' : '' }}>Quiz</option>
                                        <option value="EXAM" {{ request('type') == 'EXAM' ? 'selected' : '' }}>Exam</option>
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
                                        <th class="min-w-300px">Tugas</th>
                                        <th class="min-w-200px">Kelas</th>
                                        <th class="min-w-100px">Tipe</th>
                                        <th class="min-w-100px">Due Date</th>
                                        <th class="min-w-100px text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-600 fw-semibold">
                                    @forelse($assignments as $index => $item)
                                        <tr>
                                            <td>{{ $assignments->firstItem() + $index }}</td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <a href="{{ route('teacher.assignments.show', $item->id) }}" class="text-dark fw-bold text-hover-primary fs-6 mb-1">{{ $item->title }}</a>
                                                    <span class="text-gray-400 fs-7">Skor Maks: {{ $item->max_score }}</span>
                                                </div>
                                            </td>
                                            <td>{{ optional($item->courseClass->course)->title ?? '-' }} - {{ optional($item->courseClass)->title ?? '-' }}</td>
                                            <td>
                                                @if($item->question_type == 'ASSIGNMENT')
                                                    <span class="badge badge-light-primary">Assignment</span>
                                                @elseif($item->question_type == 'QUIZ')
                                                    <span class="badge badge-light-warning">Quiz</span>
                                                @else
                                                    <span class="badge badge-light-danger">Exam</span>
                                                @endif
                                            </td>
                                            <td>{{ $item->due_date ? $item->due_date->format('d M Y H:i') : '-' }}</td>
                                            <td class="text-end">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <a href="{{ route('teacher.assignments.show', $item->id) }}" class="btn btn-icon btn-light btn-active-light-info btn-sm" title="Detail">
                                                        <i class="ki-duotone ki-eye fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                                    </a>
                                                    <a href="{{ route('teacher.assignments.edit', $item->id) }}" class="btn btn-icon btn-light btn-active-light-primary btn-sm" title="Edit">
                                                        <i class="ki-duotone ki-pencil fs-2"><span class="path1"></span><span class="path2"></span></i>
                                                    </a>
                                                    <form id="delete-form-{{ $item->id }}" action="{{ route('teacher.assignments.destroy', $item->id) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-icon btn-light-danger btn-active-danger btn-sm btn-delete" data-id="delete-form-{{ $item->id }}" title="Hapus">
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
                                                    <i class="ki-duotone ki-document fs-5x text-gray-400 mb-5"><span class="path1"></span><span class="path2"></span></i>
                                                    <span class="text-gray-600 fs-4">Tidak ada tugas ditemukan</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($assignments->hasPages())
                        <div class="d-flex justify-content-between align-items-center flex-wrap pt-6">
                            <div class="fs-6 fw-semibold text-gray-700">Menampilkan {{ $assignments->firstItem() }} sampai {{ $assignments->lastItem() }} dari {{ $assignments->total() }} tugas</div>
                            {{ $assignments->links() }}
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
                text: "Apakah Anda yakin ingin menghapus tugas ini?",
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
