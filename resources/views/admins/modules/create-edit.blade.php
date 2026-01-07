@extends('layouts.master')

@section('content')
<div class="app-main flex-column flex-row-fluid mt-5" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="d-flex justify-content-between align-items-center mb-8">
                    <div>
                        <h1 class="text-dark fw-bold fs-2x mb-2">{{ isset($module) ? 'Edit Modul' : 'Tambah Modul Baru' }}</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">{{ isset($module) ? 'Perbarui informasi modul' : 'Isi formulir di bawah untuk menambahkan modul baru' }}</p>
                    </div>
                    <a href="{{ route('admin.modules.index') }}" class="btn btn-light-primary fw-bold">
                        <i class="ki-duotone ki-arrow-left fs-2"><span class="path1"></span><span class="path2"></span></i>
                        Kembali
                    </a>
                </div>

                <div class="card">
                    <div class="card-body p-10">
                        @php($moduleObj = (isset($module) && is_object($module)) ? $module : null)
                        <form id="kt_form_module" action="{{ $moduleObj ? route('admin.modules.update', $moduleObj->id) : route('admin.modules.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @if($moduleObj) @method('PUT') @endif

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="fv-row mb-10">
                                        <label class="required fw-semibold fs-6 mb-2">Kursus</label>
                                        <select id="course_select" name="course_id" class="form-select form-select-solid @error('course_id') is-invalid @enderror" data-control="select2" data-placeholder="Pilih kursus" required>
                                            <option value="">Pilih kursus</option>
                                            @foreach($courses as $course)
                                                <option value="{{ $course->id }}" 
                                                    @if(old('course_id'))
                                                        {{ old('course_id') == $course->id ? 'selected' : '' }}
                                                    @elseif($moduleObj && isset($moduleObj->courseClass) && isset($moduleObj->courseClass->course) && $moduleObj->courseClass->course->id === $course->id)
                                                        selected
                                                    @endif>
                                                    {{ $course->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="fv-row mb-10">
                                        <label class="required fw-semibold fs-6 mb-2">Kelas</label>
                                        <select name="course_class_id" id="class_select" class="form-select form-select-solid @error('course_class_id') is-invalid @enderror" data-control="select2" data-placeholder="Pilih kelas" required>
                                            <option value="">Pilih kelas</option>
                                            @if(old('course_class_id'))
                                                <option value="{{ old('course_class_id') }}" selected>Terpilih sebelumnya</option>
                                            @elseif($moduleObj && isset($moduleObj->courseClass))
                                                <option value="{{ $moduleObj->courseClass->id }}" selected>{{ $moduleObj->courseClass->title }}</option>
                                            @elseif(isset($classes) && count($classes))
                                                @foreach($classes as $class)
                                                    <option value="{{ $class->id }}">{{ optional($class->course)->title ?? '-' }} - {{ $class->title }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('course_class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="fv-row mb-10">
                                        <label class="required fw-semibold fs-6 mb-2">Judul Modul</label>
                                        <input type="text" name="title" class="form-control form-control-solid @error('title') is-invalid @enderror" placeholder="Masukkan judul modul" value="{{ old('title', $moduleObj ? $moduleObj->title : '') }}" required />
                                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 fv-row mb-10">
                                            <label class="required fw-semibold fs-6 mb-2">Tipe</label>
                                            <select name="type" class="form-select form-select-solid @error('type') is-invalid @enderror" required>
                                                <option value="">Pilih tipe</option>
                                                @php($types = ($types ?? ['VIDEO' => 'Video', 'DOCUMENT' => 'Dokumen', 'TEXT' => 'Teks']))
                                                @foreach($types as $val => $label)
                                                    <option value="{{ $val }}" {{ old('type', $moduleObj ? $moduleObj->type : '') == $val ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6 fv-row mb-10">
                                            <label class="required fw-semibold fs-6 mb-2">Urutan</label>
                                            <input type="number" name="order_no" class="form-control form-control-solid @error('order_no') is-invalid @enderror" value="{{ old('order_no', $moduleObj ? $moduleObj->order_no : 0) }}" min="0" required />
                                            @error('order_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>

                                    <div class="fv-row mb-10">
                                        <label class="fw-semibold fs-6 mb-2">Konten</label>
                                        <textarea name="content" class="form-control form-control-solid @error('content') is-invalid @enderror" rows="6" placeholder="Masukkan konten modul">{{ old('content', $moduleObj ? $moduleObj->content : '') }}</textarea>
                                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="fv-row mb-10">
                                        <label class="fw-semibold fs-6 mb-2">Lampiran</label>
                                        <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror" />
                                        <div class="form-text">Maks 5MB</div>
                                        @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        @if($moduleObj && $moduleObj->attachment)
                                            <div class="mt-3">
                                                <a href="{{ asset('storage/' . $moduleObj->attachment) }}" target="_blank">Lihat Lampiran Saat Ini</a>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="fv-row mb-10">
                                        <label class="required fw-semibold fs-6 mb-2">Status</label>
                                        <select name="is_published" class="form-select form-select-solid @error('is_published') is-invalid @enderror" required>
                                            @php($pubDefault = ($moduleObj && $moduleObj->is_published) ? '1' : '0')
                                            <option value="1" {{ old('is_published', $pubDefault) == '1' ? 'selected' : '' }}>Published</option>
                                            <option value="0" {{ old('is_published', $pubDefault) == '0' ? 'selected' : '' }}>Draft</option>
                                        </select>
                                        @error('is_published')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end pt-10">
                                <a href="{{ route('admin.modules.index') }}" class="btn btn-light me-3">Batal</a>
                                <button type="submit" class="btn btn-primary">
                                    <span class="indicator-label">{{ $moduleObj ? 'Perbarui Modul' : 'Simpan Modul' }}</span>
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

        function loadClasses(courseId, preselect) {
            const $classSelect = $('#class_select');
            $classSelect.empty().append('<option value="">Memuat...</option>').trigger('change');
            if(!courseId){
                $classSelect.empty().append('<option value="">Pilih kelas</option>').trigger('change');
                return;
            }
            $.getJSON("{{ url('admin/courses') }}/" + courseId + "/classes", function(resp){
                $classSelect.empty().append('<option value="">Pilih kelas</option>');
                if(resp.success){
                    resp.data.forEach(function(cls){
                        const selected = preselect && preselect === cls.id ? 'selected' : '';
                        $classSelect.append('<option value="'+cls.id+'" '+selected+'>'+cls.title+'</option>');
                    });
                }
                $classSelect.trigger('change');
            }).fail(function(){
                $classSelect.empty().append('<option value="">Gagal memuat kelas</option>').trigger('change');
            });
        }

        const initialCourse = $('#course_select').val();
        const preselectedClass = '{{ old('course_class_id') ?: ($moduleObj && isset($moduleObj->courseClass) ? $moduleObj->courseClass->id : '') }}';
        if(initialCourse && preselectedClass){
            loadClasses(initialCourse, preselectedClass);
        }

        $('#course_select').on('change', function(){
            loadClasses($(this).val(), null);
        });

        $('#kt_form_module').on('submit', function(){
            const btn = $(this).find('button[type="submit"]');
            btn.attr('data-kt-indicator', 'on');
            btn.prop('disabled', true);
        });
    });
</script>
@endpush
