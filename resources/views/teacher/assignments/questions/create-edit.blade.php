@extends('layouts.master')

@section('content')
<script>
    function toggleOptions() {
        const type = document.getElementById('question_type').value;
        const section = document.getElementById('options-section');
        
        if (type === 'MULTIPLE_CHOICE') {
            section.style.display = 'block';
        } else {
            section.style.display = 'none';
        }
    }
</script>
<div class="app-main flex-column flex-row-fluid mt-5" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="d-flex justify-content-between align-items-center mb-8">
                    <div>
                        <h1 class="text-dark fw-bold fs-2x mb-2">{{ isset($question) ? 'Edit Soal' : 'Tambah Soal Baru' }}</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">{{ $assignment->title }}</p>
                    </div>
                    <a href="{{ route('teacher.assignments.questions.index', $assignment->id) }}" class="btn btn-light-primary fw-bold">
                        <i class="ki-duotone ki-arrow-left fs-2"><span class="path1"></span><span class="path2"></span></i>
                        Kembali
                    </a>
                </div>

                <div class="card">
                    <div class="card-body p-10">
                        <form method="POST" action="{{ isset($question) ? route('teacher.assignments.questions.update', [$assignment->id, $question->id]) : route('teacher.assignments.questions.store', $assignment->id) }}">
                            @csrf
                            @if(isset($question)) @method('PUT') @endif

                            <div class="row mb-6">
                                <div class="col-md-8">
                                    <div class="fv-row mb-6">
                                        <label class="required fw-semibold fs-6 mb-2">Teks Soal</label>
                                        <textarea name="question_text" class="form-control form-control-solid @error('question_text') is-invalid @enderror" rows="4" required>{{ old('question_text', $question->question_text ?? '') }}</textarea>
                                        @error('question_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="fv-row mb-6">
                                                <label class="required fw-semibold fs-6 mb-2">Tipe Soal</label>
                                                <select name="question_type" id="question_type" class="form-select form-select-solid @error('question_type') is-invalid @enderror" required onchange="toggleOptions()">
                                                    @php($qType = old('question_type', $question->question_type ?? 'MULTIPLE_CHOICE'))
                                                    <option value="MULTIPLE_CHOICE" {{ $qType === 'MULTIPLE_CHOICE' ? 'selected' : '' }}>Pilihan Ganda</option>
                                                    <option value="ESSAY" {{ $qType === 'ESSAY' ? 'selected' : '' }}>Essay</option>
                                                </select>
                                                @error('question_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="fv-row mb-6">
                                                <label class="required fw-semibold fs-6 mb-2">Urutan</label>
                                                <input type="number" name="order_no" class="form-control form-control-solid @error('order_no') is-invalid @enderror" min="0" value="{{ old('order_no', $question->order_no ?? 0) }}" required />
                                                @error('order_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Options Section (for MULTIPLE_CHOICE only) -->
                            <div id="options-section" class="row mb-6" style="display:{{ $qType === 'MULTIPLE_CHOICE' ? 'block' : 'none' }}!important;">
                                <div class="col-md-12">
                                    <h4 class="fw-bold mb-4">Pilihan Jawaban</h4>
                                    <div id="options-container">
                                        @if(isset($question) && $question->question_type === 'MULTIPLE_CHOICE' && count($question->options))
                                            @foreach($question->options as $idx => $opt)
                                                <div class="option-group mb-4 p-4 border border-gray-200 rounded">
                                                    <div class="row">
                                                        <div class="col-md-9">
                                                            <label class="fw-semibold fs-6 mb-2">Opsi {{ chr(65 + $idx) }}</label>
                                                            <input type="text" name="options[]" class="form-control form-control-solid @error('options.*') is-invalid @enderror" value="{{ $opt->option_text }}" placeholder="Masukkan pilihan" />
                                                        </div>
                                                        <div class="col-md-3 d-flex align-items-end">
                                                            <div class="form-check">
                                                                <input type="radio" name="correct_option" value="{{ $idx }}" class="form-check-input" {{ $opt->is_correct ? 'checked' : '' }} />
                                                                <label class="form-check-label">Jawaban Benar</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            @for($i = 0; $i < 4; $i++)
                                                <div class="option-group mb-4 p-4 border border-gray-200 rounded">
                                                    <div class="row">
                                                        <div class="col-md-9">
                                                            <label class="fw-semibold fs-6 mb-2">Opsi {{ chr(65 + $i) }}</label>
                                                            <input type="text" name="options[]" class="form-control form-control-solid" placeholder="Masukkan pilihan" />
                                                        </div>
                                                        <div class="col-md-3 d-flex align-items-end">
                                                            <div class="form-check">
                                                                <input type="radio" name="correct_option" value="{{ $i }}" class="form-check-input" {{ $i === 0 ? 'checked' : '' }} />
                                                                <label class="form-check-label">Jawaban Benar</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endfor
                                        @endif
                                    </div>
                                    <!-- <button type="button" id="add-option-btn" class="btn btn-light mt-3">+ Tambah Pilihan</button> -->
                                    @error('options')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 pt-6">
                                <a href="{{ route('teacher.assignments.questions.index', $assignment->id) }}" class="btn btn-light">Batal</a>
                                <button type="submit" class="btn btn-primary">{{ isset($question) ? 'Perbarui' : 'Simpan' }}</button>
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
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize on page load
        toggleOptions();

        let optionCount = document.querySelectorAll('.option-group').length || 4;

        // Add option button
        const addBtn = document.getElementById('add-option-btn');
        if (addBtn) {
            addBtn.addEventListener('click', function() {
                const newOption = document.createElement('div');
                newOption.className = 'option-group mb-4 p-4 border border-gray-200 rounded';
                newOption.innerHTML = `
                    <div class="row">
                        <div class="col-md-9">
                            <label class="fw-semibold fs-6 mb-2">Opsi ${String.fromCharCode(65 + optionCount)}</label>
                            <input type="text" name="options[]" class="form-control form-control-solid" placeholder="Masukkan pilihan" />
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <div class="form-check me-2">
                                <input type="radio" name="correct_option" value="${optionCount}" class="form-check-input" />
                                <label class="form-check-label">Jawaban Benar</label>
                            </div>
                            <button type="button" class="btn btn-sm btn-light-danger remove-option-btn">Hapus</button>
                        </div>
                    </div>
                `;
                document.getElementById('options-container').appendChild(newOption);
                optionCount++;

                // Add delete listener to new button
                newOption.querySelector('.remove-option-btn').addEventListener('click', function() {
                    this.closest('.option-group').remove();
                });
            });
        }

        // Remove option buttons
        document.addEventListener('click', function(e) {
            if (e.target.closest('.remove-option-btn')) {
                e.target.closest('.option-group').remove();
            }
        });
    });
</script>
@endpush
