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
                            <li class="breadcrumb-item"><a href="{{ route('teacher.classes.show', $assignment->course_class_id) }}" class="text-gray-600 text-hover-primary">{{ $assignment->courseClass->title }}</a></li>
                            <li class="breadcrumb-item text-gray-900 active" aria-current="page">Edit Tugas</li>
                        </ol>
                    </nav>
                </div>
                <!--end::Breadcrumb-->

                <!--begin::Card-->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title fw-bold text-dark">Edit Tugas</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('teacher.assignments.update', $assignment->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-5">
                                <label class="form-label required">Judul Tugas</label>
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $assignment->title) }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-5">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5">{{ old('description', $assignment->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-5">
                                <label class="form-label required">Tipe Tugas</label>
                                <select name="question_type" class="form-select @error('question_type') is-invalid @enderror" required>
                                    <option value="">Pilih Tipe Tugas</option>
                                    <option value="ASSIGNMENT" {{ old('question_type', $assignment->question_type) == 'ASSIGNMENT' ? 'selected' : '' }}>Assignment</option>
                                    <option value="QUIZ" {{ old('question_type', $assignment->question_type) == 'QUIZ' ? 'selected' : '' }}>Kuis</option>
                                    <option value="EXAM" {{ old('question_type', $assignment->question_type) == 'EXAM' ? 'selected' : '' }}>Ujian</option>
                                </select>
                                @error('question_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-5">
                                <label class="form-label required">Nilai Maksimal</label>
                                <input type="number" name="max_score" class="form-control @error('max_score') is-invalid @enderror" value="{{ old('max_score', $assignment->max_score) }}" min="1" required>
                                @error('max_score')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-5">
                                <label class="form-label">Deadline</label>
                                <input type="datetime-local" name="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date', $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('Y-m-d\TH:i') : '') }}">
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-5">
                                <label class="form-label">Urutan</label>
                                <input type="number" name="order_no" class="form-control @error('order_no') is-invalid @enderror" value="{{ old('order_no', $assignment->order_no) }}" min="0">
                                @error('order_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ url()->previous() }}" class="btn btn-light">Batal</a>
                                <button type="submit" class="btn btn-primary">Update Tugas</button>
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
