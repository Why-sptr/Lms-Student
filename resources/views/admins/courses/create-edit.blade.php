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
                        <h1 class="text-dark fw-bold fs-2x mb-2">
                            {{ isset($course) ? 'Edit Kursus' : 'Tambah Kursus Baru' }}
                        </h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">
                            {{ isset($course) ? 'Perbarui informasi kursus' : 'Isi formulir di bawah untuk menambahkan kursus baru' }}
                        </p>
                    </div>
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-light-primary fw-bold">
                        <i class="ki-duotone ki-arrow-left fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Kembali
                    </a>
                </div>
                <!--end::Header-->

                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card body-->
                    <div class="card-body p-10">
                        <form id="kt_form_course" 
                              action="{{ isset($course) ? route('admin.courses.update', $course->id) : route('admin.courses.store') }}" 
                              method="POST"
                              enctype="multipart/form-data">
                            @csrf
                            @if(isset($course))
                                @method('PUT')
                            @endif
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <!--begin::Input group - Title-->
                                    <div class="fv-row mb-10">
                                        <label class="required fw-semibold fs-6 mb-2">Judul Kursus</label>
                                        <input type="text" name="title" 
                                               class="form-control form-control-solid @error('title') is-invalid @enderror" 
                                               placeholder="Masukkan judul kursus" 
                                               value="{{ old('title', $course->title ?? '') }}" 
                                               required />
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group - Category-->
                                    <div class="fv-row mb-10">
                                        <label class="required fw-semibold fs-6 mb-2">Kategori</label>
                                        <select name="category_id" 
                                                class="form-select form-select-solid @error('category_id') is-invalid @enderror" 
                                                data-control="select2"
                                                data-placeholder="Pilih kategori"
                                                required>
                                            <option value="">Pilih kategori</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" 
                                                        {{ old('category_id', $course->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group - Description-->
                                    <div class="fv-row mb-10">
                                        <label class="fw-semibold fs-6 mb-2">Deskripsi</label>
                                        <textarea name="description" 
                                                  class="form-control form-control-solid @error('description') is-invalid @enderror" 
                                                  rows="6" 
                                                  placeholder="Masukkan deskripsi kursus">{{ old('description', $course->description ?? '') }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!--end::Input group-->

                                    <div class="row">
                                        <!--begin::Input group - Level-->
                                        <div class="col-md-6 fv-row mb-10">
                                            <label class="required fw-semibold fs-6 mb-2">Level</label>
                                            <select name="level" 
                                                    class="form-select form-select-solid @error('level') is-invalid @enderror" 
                                                    required>
                                                <option value="">Pilih level</option>
                                                <option value="BEGINNER" {{ old('level', $course->level ?? '') == 'BEGINNER' ? 'selected' : '' }}>
                                                    Beginner
                                                </option>
                                                <option value="INTERMEDIATE" {{ old('level', $course->level ?? '') == 'INTERMEDIATE' ? 'selected' : '' }}>
                                                    Intermediate
                                                </option>
                                                <option value="ADVANCED" {{ old('level', $course->level ?? '') == 'ADVANCED' ? 'selected' : '' }}>
                                                    Advanced
                                                </option>
                                            </select>
                                            @error('level')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group - Status-->
                                        <div class="col-md-6 fv-row mb-10">
                                            <label class="required fw-semibold fs-6 mb-2">Status</label>
                                            <select name="status" 
                                                    class="form-select form-select-solid @error('status') is-invalid @enderror" 
                                                    required>
                                                <option value="">Pilih status</option>
                                                <option value="DRAFT" {{ old('status', $course->status ?? 'DRAFT') == 'DRAFT' ? 'selected' : '' }}>
                                                    Draft
                                                </option>
                                                <option value="PUBLISHED" {{ old('status', $course->status ?? '') == 'PUBLISHED' ? 'selected' : '' }}>
                                                    Published
                                                </option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <!--begin::Input group - Thumbnail-->
                                    <div class="fv-row mb-10">
                                        <label class="fw-semibold fs-6 mb-2">Thumbnail</label>
                                        <div class="text-center border border-dashed border-gray-300 rounded p-5">
                                            <div class="mb-5">
                                                @if(isset($course) && $course->thumbnail)
                                                    <img id="thumbnail-preview" 
                                                         src="{{ asset('storage/' . $course->thumbnail) }}" 
                                                         class="img-fluid rounded mb-3" 
                                                         style="max-height: 200px;" />
                                                @else
                                                    <img id="thumbnail-preview" 
                                                         src="{{ asset('assets/media/svg/files/blank-image.svg') }}" 
                                                         class="img-fluid rounded mb-3" 
                                                         style="max-height: 200px; display: none;" />
                                                @endif
                                            </div>
                                            <input type="file" 
                                                   name="thumbnail" 
                                                   id="thumbnail" 
                                                   class="form-control @error('thumbnail') is-invalid @enderror" 
                                                   accept="image/*" />
                                            <div class="form-text">Format: JPG, PNG, GIF (Max: 2MB)</div>
                                            @error('thumbnail')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!--end::Input group-->
                                </div>
                            </div>

                            <!--begin::Actions-->
                            <div class="d-flex justify-content-end pt-10">
                                <a href="{{ route('admin.courses.index') }}" class="btn btn-light me-3">Batal</a>
                                <button type="submit" class="btn btn-primary">
                                    <span class="indicator-label">
                                        {{ isset($course) ? 'Perbarui Kursus' : 'Simpan Kursus' }}
                                    </span>
                                    <span class="indicator-progress">Menyimpan... 
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                            </div>
                            <!--end::Actions-->
                        </form>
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
        // Initialize Select2
        $('[data-control="select2"]').select2({
            placeholder: function() {
                return $(this).data('placeholder');
            },
            allowClear: true
        });

        // Preview thumbnail
        $('#thumbnail').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#thumbnail-preview').attr('src', e.target.result).show();
                }
                reader.readAsDataURL(file);
            }
        });

        // Form submission handling
        $('#kt_form_course').on('submit', function() {
            const submitButton = $(this).find('button[type="submit"]');
            submitButton.attr('data-kt-indicator', 'on');
            submitButton.prop('disabled', true);
        });
    });
</script>
@endpush
