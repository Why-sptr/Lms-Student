@extends('layouts.master')

@section('content')
<div class="app-main flex-column flex-row-fluid mt-5" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="d-flex justify-content-between align-items-center mb-8">
                    <div>
                        <h1 class="text-dark fw-bold fs-2x mb-2">{{ isset($assignment) ? 'Edit Tugas' : 'Tambah Tugas Baru' }}</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">{{ isset($assignment) ? 'Perbarui informasi tugas' : 'Isi formulir di bawah untuk menambahkan tugas baru' }}</p>
                    </div>
                    <a href="{{ route('admin.assignments.index') }}" class="btn btn-light-primary fw-bold">
                        <i class="ki-duotone ki-arrow-left fs-2"><span class="path1"></span><span class="path2"></span></i>
                        Kembali
                    </a>
                </div>

                <div class="card">
                    <div class="card-body p-10">
                        <form id="kt_form_assignment" action="{{ isset($assignment) ? route('admin.assignments.update', $assignment->id) : route('admin.assignments.store') }}" method="POST">
                            @csrf
                            @if(isset($assignment)) @method('PUT') @endif

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="fv-row mb-10">
                                        <label class="required fw-semibold fs-6 mb-2">Kelas</label>
                                        <select name="course_class_id" class="form-select form-select-solid @error('course_class_id') is-invalid @enderror" data-control="select2" data-placeholder="Pilih kelas" required>
                                            <option value="">Pilih kelas</option>
                                            @foreach($classes as $class)
                                                <option value="{{ $class->id }}" {{ old('course_class_id', isset($assignment) ? $assignment->course_class_id : '') == $class->id ? 'selected' : '' }}>
                                                    {{ optional($class->course)->title ?? '-' }} - {{ $class->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('course_class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="fv-row mb-10">
                                        <label class="required fw-semibold fs-6 mb-2">Judul Tugas</label>
                                        <input type="text" name="title" class="form-control form-control-solid @error('title') is-invalid @enderror" placeholder="Masukkan judul tugas" value="{{ old('title', isset($assignment) ? $assignment->title : '') }}" required />
                                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="fv-row mb-10">
                                        <label class="fw-semibold fs-6 mb-2">Deskripsi</label>
                                        <textarea name="description" class="form-control form-control-solid @error('description') is-invalid @enderror" rows="6" placeholder="Masukkan deskripsi tugas">{{ old('description', isset($assignment) ? $assignment->description : '') }}</textarea>
                                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 fv-row mb-10">
                                            <label class="required fw-semibold fs-6 mb-2">Tipe</label>
                                            <select name="question_type" class="form-select form-select-solid @error('question_type') is-invalid @enderror" required>
                                                <option value="">Pilih tipe</option>
                                                @php($types = ($types ?? ['ASSIGNMENT' => 'Assignment', 'QUIZ' => 'Quiz', 'EXAM' => 'Exam']))
                                                @foreach($types as $val => $label)
                                                    <option value="{{ $val }}" {{ old('question_type', isset($assignment) ? $assignment->question_type : '') == $val ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            @error('question_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6 fv-row mb-10">
                                            <label class="required fw-semibold fs-6 mb-2">Urutan</label>
                                            <input type="number" name="order_no" class="form-control form-control-solid @error('order_no') is-invalid @enderror" value="{{ old('order_no', isset($assignment) ? $assignment->order_no : 0) }}" min="0" required />
                                            @error('order_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="fv-row mb-10">
                                        <label class="fw-semibold fs-6 mb-2">Deadline</label>
                                        <input type="datetime-local" name="due_date" class="form-control form-control-solid @error('due_date') is-invalid @enderror" value="{{ old('due_date', isset($assignment) && $assignment->due_date ? $assignment->due_date->format('Y-m-d\TH:i') : '') }}" />
                                        @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="fv-row mb-10">
                                        <label class="required fw-semibold fs-6 mb-2">Skor Maksimal</label>
                                        <input type="number" name="max_score" class="form-control form-control-solid @error('max_score') is-invalid @enderror" value="{{ old('max_score', isset($assignment) ? $assignment->max_score : 100) }}" min="1" required />
                                        @error('max_score')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end pt-10">
                                <a href="{{ route('admin.assignments.index') }}" class="btn btn-light me-3">Batal</a>
                                <button type="submit" class="btn btn-primary">
                                    <span class="indicator-label">{{ isset($assignment) ? 'Perbarui Tugas' : 'Simpan Tugas' }}</span>
                                    <span class="indicator-progress">Menyimpan... <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                            </div>
                        </form>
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
        $('[data-control="select2"]').select2({ placeholder: function(){ return $(this).data('placeholder'); }, allowClear: true });
        $('#kt_form_assignment').on('submit', function(){
            const btn = $(this).find('button[type="submit"]');
            btn.attr('data-kt-indicator', 'on');
            btn.prop('disabled', true);
        });
    });
</script>
@endpush
