@extends('layouts.master')

@section('content')
<div class="app-main flex-column flex-row-fluid mt-5" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="d-flex justify-content-between align-items-center mb-8">
                    <div>
                        <h1 class="text-dark fw-bold fs-2x mb-2">Daftar Soal - {{ $assignment->title }}</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">
                            Tipe: <span class="badge badge-light-info">{{ $assignment->question_type }}</span>
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        @if($assignment->question_type === 'QUIZ' || $assignment->question_type === 'EXAM')
                            <a href="{{ route('teacher.assignments.questions.create', $assignment->id) }}" class="btn btn-dark fw-bold">
                                <i class="ki-duotone ki-plus fs-2"><span class="path1"></span><span class="path2"></span></i>
                                Tambah Soal
                            </a>
                        @endif
                        <a href="{{ route('teacher.assignments.show', $assignment->id) }}" class="btn btn-light-primary fw-bold">
                            <i class="ki-duotone ki-arrow-left fs-2"><span class="path1"></span><span class="path2"></span></i>
                            Kembali
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success d-flex align-items-center mb-8">
                        <i class="ki-duotone ki-check-circle fs-2x text-success me-4"><span class="path1"></span><span class="path2"></span></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger d-flex align-items-center mb-8">
                        <i class="ki-duotone ki-cross-circle fs-2x text-danger me-4"><span class="path1"></span><span class="path2"></span></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($assignment->question_type !== 'QUIZ' && $assignment->question_type !== 'EXAM')
                    <div class="alert alert-info d-flex align-items-center mb-8">
                        <i class="ki-duotone ki-information fs-2x text-info me-4"><span class="path1"></span><span class="path2"></span></i>
                        <span>Tipe "{{ $assignment->question_type }}" tidak memerlukan soal pilihan ganda. Silakan gunakan form deskripsi pada halaman tugas.</span>
                    </div>
                @else
                    <div class="card">
                        <div class="card-header border-0 pt-6">
                            <div class="card-title"><h3 class="fw-bold m-0">Soal ({{ count($assignment->questions) }})</h3></div>
                        </div>
                        <div class="card-body">
                            @forelse($assignment->questions as $question)
                                <div class="mb-8 p-6 border border-gray-200 rounded">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div class="flex-grow-1">
                                            <h5 class="fw-bold mb-1">Soal {{ $question->order_no + 1 }}: {{ $question->question_text }}</h5>
                                            <span class="badge badge-light-secondary">{{ $question->question_type }}</span>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('teacher.assignments.questions.edit', [$assignment->id, $question->id]) }}" class="btn btn-sm btn-light-primary" title="Edit">
                                                <i class="ki-duotone ki-pencil fs-2"><span class="path1"></span><span class="path2"></span></i>
                                            </a>
                                            <button class="btn btn-sm btn-light-danger btn-delete-question" data-url="{{ route('teacher.assignments.questions.destroy', [$assignment->id, $question->id]) }}" data-id="{{ $question->id }}" title="Hapus">
                                                <i class="ki-duotone ki-trash fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                                            </button>
                                        </div>
                                    </div>

                                    @if($question->question_type === 'MULTIPLE_CHOICE' && count($question->options))
                                        <div class="mt-4">
                                            <small class="text-muted fw-semibold">PILIHAN:</small>
                                            <ul class="list-unstyled mt-2">
                                                @foreach($question->options as $idx => $option)
                                                    <li class="mb-2">
                                                        <span class="badge {{ $option->is_correct ? 'badge-light-success' : 'badge-light-gray' }} me-2">
                                                            {{ chr(65 + $idx) }}
                                                        </span>
                                                        {{ $option->option_text }}
                                                        @if($option->is_correct)
                                                            <i class="ki-duotone ki-check-circle text-success ms-2"><span class="path1"></span><span class="path2"></span></i>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="text-center py-10">
                                    <i class="ki-duotone ki-file fs-5x text-gray-400 mb-3"><span class="path1"></span><span class="path2"></span></i>
                                    <p class="text-gray-600">Belum ada soal. <a href="{{ route('teacher.assignments.questions.create', $assignment->id) }}">Tambah soal pertama</a></p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function(){
        $(document).on('click', '.btn-delete-question', function(e){
            e.preventDefault();
            const url = $(this).data('url');
            const id = $(this).data('id');
            
            Swal.fire({
                title: 'Hapus Soal?',
                text: 'Soal dan semua jawabannya akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Hapus',
                confirmButtonColor: '#dc3545',
                cancelButtonText: 'Batal'
            }).then(function(result){
                if(result.isConfirmed){
                    let form = $('<form method="POST" style="display:none;"></form>');
                    form.attr('action', url);
                    form.append('@csrf');
                    form.append('@method("DELETE")');
                    $('body').append(form);
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
