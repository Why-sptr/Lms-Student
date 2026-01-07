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
                            <li class="breadcrumb-item text-gray-900 active" aria-current="page">Pengaturan</li>
                        </ol>
                    </nav>
                </div>
                <!--end::Breadcrumb-->

                <!--begin::Card-->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title fw-bold text-dark">Pengaturan Kelas</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('teacher.classes.settings.update', $courseClass->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-5">
                                <label class="form-label">Kursus</label>
                                <input type="text" class="form-control" value="{{ $courseClass->course->title }}" disabled>
                            </div>

                            <div class="mb-5">
                                <label class="form-label required">Nama Kelas</label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $courseClass->title) }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-5">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description', $courseClass->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-5">
                                    <label class="form-label">Tanggal Mulai</label>
                                    <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', $courseClass->start_date) }}">
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-5">
                                    <label class="form-label">Tanggal Selesai</label>
                                    <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', $courseClass->end_date) }}">
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-5">
                                <label class="form-label">Maksimal Mahasiswa</label>
                                <input type="number" name="max_student" class="form-control @error('max_student') is-invalid @enderror" value="{{ old('max_student', $courseClass->max_student) }}" min="1">
                                @error('max_student')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-5">
                                <label class="form-label required">Status</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="ACTIVE" {{ old('status', $courseClass->status) == 'ACTIVE' ? 'selected' : '' }}>Aktif</option>
                                    <option value="INACTIVE" {{ old('status', $courseClass->status) == 'INACTIVE' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('teacher.classes.show', $courseClass->id) }}" class="btn btn-light">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
