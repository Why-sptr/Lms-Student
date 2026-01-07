@extends('layouts.master')

@section('content')
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                
                <!--begin::Breadcrumb-->
                <div class="mb-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb text-gray-600 fw-semibold fs-6 mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('teacher.classes.index') }}" class="text-gray-600 text-hover-primary">Kelas Saya</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('teacher.classes.show', $courseClass->id) }}" class="text-gray-600 text-hover-primary">{{ $courseClass->title }}</a></li>
                            <li class="breadcrumb-item text-gray-900 active" aria-current="page">Tambah Materi</li>
                        </ol>
                    </nav>
                </div>
                <!--end::Breadcrumb-->

                <!--begin::Card-->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title fw-bold text-dark">Tambah Materi Baru</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('teacher.materials.store', $courseClass->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="mb-5">
                                <label class="form-label required">Judul Materi</label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-5">
                                    <label class="form-label required">Tipe Konten</label>
                                    <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                        <option value="">Pilih Tipe Konten</option>
                                        <option value="TEXT" {{ old('type') == 'TEXT' ? 'selected' : '' }}>Teks</option>
                                        <option value="DOCUMENT" {{ old('type') == 'DOCUMENT' ? 'selected' : '' }}>Dokumen</option>
                                        <option value="VIDEO" {{ old('type') == 'VIDEO' ? 'selected' : '' }}>Video</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-5">
                                    <label class="form-label required">Urutan</label>
                                    <input type="number" name="order_no" class="form-control @error('order_no') is-invalid @enderror" value="{{ old('order_no', 0) }}" min="0" required>
                                    @error('order_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-5">
                                <label class="form-label">Konten</label>
                                <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="5">{{ old('content') }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-5">
                                <label class="form-label">File Lampiran</label>
                                <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror">
                                <div class="form-text">Maksimal 5MB (PDF, Word, PowerPoint, Video, etc)</div>
                                @error('attachment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('teacher.classes.show', $courseClass->id) }}" class="btn btn-light">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Materi</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!--end::Card-->

            </div>
        </div>
    </div>
</div>
@endsection
