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
                        <h1 class="text-dark fw-bold fs-2x mb-2">Pendaftaran Kursus</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">Daftar dan kelola kursus Anda</p>
                    </div>
                </div>
                <!--end::Header-->

                @if(session('success'))
                <div class="alert alert-success d-flex align-items-center mb-8">
                    <i class="ki-duotone ki-check-circle fs-2x text-success me-4">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    <div class="d-flex flex-column">
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger d-flex align-items-center mb-8">
                    <i class="ki-duotone ki-cross-circle fs-2x text-danger me-4">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    <div class="d-flex flex-column">
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
                @endif

                <!--begin::Enrolled Courses-->
                @if($enrolledClasses->count() > 0)
                <div class="mb-10">
                    <h3 class="text-dark fw-bold fs-2 mb-6">Kursus Saya</h3>
                    <div class="row g-6 g-xl-9">
                        @forelse($enrolledClasses as $enrollment)
                        <div class="col-md-6 col-xl-4">
                            <div class="card h-100 border border-gray-300">
                                @if($enrollment->courseClass->course->thumbnail)
                                <!--begin::Card header-->
                                <div class="card-header border-0 pt-9 pb-0 min-h-150px bgi-position-center bgi-size-cover" 
                                     style="background-image: url('{{ asset('storage/' . $enrollment->courseClass->course->thumbnail) }}')">
                                    <div class="card-title">
                                        @if($enrollment->is_active)
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary">Tidak Aktif</span>
                                        @endif
                                    </div>
                                </div>
                                <!--end::Card header-->
                                @endif
                                <div class="card-body d-flex flex-column">
                                    @if(!$enrollment->courseClass->course->thumbnail)
                                    <!--begin::Status Badge-->
                                    <div class="mb-3">
                                        @if($enrollment->is_active)
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary">Tidak Aktif</span>
                                        @endif
                                    </div>
                                    <!--end::Status Badge-->
                                    @endif

                                    <!--begin::Title-->
                                    <a href="{{ route('courses.show', $enrollment->courseClass->id) }}"
                                        class="text-dark text-hover-primary fw-bold fs-3 mb-2 d-block">
                                        {{ $enrollment->courseClass->title }}
                                    </a>
                                    <!--end::Title-->

                                    <!--begin::Course Name-->
                                    <div class="mb-4">
                                        <span class="badge badge-light-primary fw-semibold fs-6">{{ $enrollment->courseClass->course->slug }}</span>
                                        <span class="text-gray-700 fw-semibold fs-6 d-block mt-2">{{ $enrollment->courseClass->course->title }}</span>
                                    </div>
                                    <!--end::Course Name-->

                                    <!--begin::Separator-->
                                    <div class="separator separator-dashed mb-4"></div>
                                    <!--end::Separator-->

                                    <!--begin::Info-->
                                    <div class="mb-6">
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="ki-duotone ki-user-tick fs-4 text-gray-600 me-3">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <span class="text-gray-700 fw-semibold fs-6">
                                                {{ $enrollment->courseClass->teacher->name ?? 'TBD' }}
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="ki-duotone ki-book fs-4 text-gray-600 me-3">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <span class="text-gray-700 fw-semibold fs-6">
                                                {{ $enrollment->courseClass->modules->count() }} materi
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="ki-duotone ki-notepad fs-4 text-gray-600 me-3">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <span class="text-gray-700 fw-semibold fs-6">
                                                {{ $enrollment->courseClass->assignments->count() }} tugas
                                            </span>
                                        </div>
                                        @if($enrollment->courseClass->description)
                                            <div class="d-flex align-items-start">
                                                <i class="ki-duotone ki-text fs-4 text-gray-600 me-3 mt-1">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>
                                                <span class="text-gray-700 fw-semibold fs-7" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                                    {{ $enrollment->courseClass->description }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                    <!--end::Info-->

                                    <!--begin::Actions-->
                                    <div class="mt-auto d-flex gap-2">
                                        <a href="{{ route('courses.show', $enrollment->courseClass->id) }}"
                                            class="btn btn-dark flex-grow-1 fw-bold">
                                            Buka Kursus
                                        </a>
                                        <form id="unenroll-form-{{ $enrollment->id }}" 
                                              action="{{ route('enrollments.destroy', $enrollment->id) }}" 
                                              method="POST" 
                                              style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" 
                                                    class="btn btn-icon btn-light-danger btn-delete" 
                                                    data-id="unenroll-form-{{ $enrollment->id }}"
                                                    title="Keluar dari kursus">
                                                <i class="ki-duotone ki-trash fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    <span class="path4"></span>
                                                    <span class="path5"></span>
                                                </i>
                                            </button>
                                        </form>
                                    </div>
                                    <!--end::Actions-->
                                </div>
                            </div>
                        </div>
                        @empty
                        @endforelse
                    </div>

                    @if($enrolledClasses->hasPages())
                    <div class="d-flex justify-content-center mt-8">
                        {{ $enrolledClasses->links() }}
                    </div>
                    @endif
                </div>
                @endif
                <!--end::Enrolled Courses-->

                <!--begin::Available Courses-->
                <div>
                    <h3 class="text-dark fw-bold fs-2 mb-6">Kursus Tersedia</h3>
                    
                    @if($availableClasses->count() > 0)
                    <div class="row g-6 g-xl-9">
                        @forelse($availableClasses as $courseClass)
                        <div class="col-md-6 col-xl-4">
                            <div class="card h-100 border border-gray-300">
                                @if($courseClass->course->thumbnail)
                                <!--begin::Card header-->
                                <div class="card-header border-0 pt-9 pb-0 min-h-150px bgi-position-center bgi-size-cover" 
                                     style="background-image: url('{{ asset('storage/' . $courseClass->course->thumbnail) }}')">
                                    <div class="card-title">
                                        @if($courseClass->status === 'ACTIVE')
                                            <span class="badge badge-success">Tersedia</span>
                                        @else
                                            <span class="badge badge-secondary">Tidak Aktif</span>
                                        @endif
                                    </div>
                                </div>
                                <!--end::Card header-->
                                @endif
                                <div class="card-body d-flex flex-column">
                                    @if(!$courseClass->course->thumbnail)
                                    <!--begin::Status Badge-->
                                    <div class="mb-3">
                                        @if($courseClass->status === 'ACTIVE')
                                            <span class="badge badge-success">Tersedia</span>
                                        @else
                                            <span class="badge badge-secondary">Tidak Aktif</span>
                                        @endif
                                    </div>
                                    <!--end::Status Badge-->
                                    @endif

                                    <!--begin::Title-->
                                    <div class="text-dark fw-bold fs-3 mb-2">
                                        {{ $courseClass->title }}
                                    </div>
                                    <!--end::Title-->

                                    <!--begin::Course Name-->
                                    <div class="mb-4">
                                        <span class="badge badge-light-primary fw-semibold fs-6">{{ $courseClass->course->slug }}</span>
                                        <span class="text-gray-700 fw-semibold fs-6 d-block mt-2">{{ $courseClass->course->title }}</span>
                                    </div>
                                    <!--end::Course Name-->

                                    <!--begin::Separator-->
                                    <div class="separator separator-dashed mb-4"></div>
                                    <!--end::Separator-->

                                    <!--begin::Info-->
                                    <div class="mb-6">
                                        @if($courseClass->start_date && $courseClass->end_date)
                                            <div class="d-flex align-items-center mb-3">
                                                <i class="ki-duotone ki-calendar fs-4 text-gray-600 me-3">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <span class="text-gray-700 fw-semibold fs-6">
                                                    {{ \Carbon\Carbon::parse($courseClass->start_date)->format('d M Y') }} - 
                                                    {{ \Carbon\Carbon::parse($courseClass->end_date)->format('d M Y') }}
                                                </span>
                                            </div>
                                        @endif
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="ki-duotone ki-user-tick fs-4 text-gray-600 me-3">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <span class="text-gray-700 fw-semibold fs-6">
                                                {{ $courseClass->teacher->name ?? 'TBD' }}
                                            </span>
                                        </div>
                                        @php
                                            $enrolledCount = $courseClass->enrollments()->where('is_active', true)->count();
                                            $capacity = $courseClass->max_student ?? 30;
                                            $percentage = $capacity > 0 ? ($enrolledCount / $capacity) * 100 : 0;
                                        @endphp
                                        <div class="d-flex align-items-center mb-3">
                                            <i class="ki-duotone ki-profile-user fs-4 text-gray-600 me-3">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                            </i>
                                            <span class="text-gray-700 fw-semibold fs-6">
                                                {{ $enrolledCount }}/{{ $capacity }} mahasiswa
                                            </span>
                                        </div>
                                        @if($courseClass->description)
                                            <div class="d-flex align-items-start">
                                                <i class="ki-duotone ki-text fs-4 text-gray-600 me-3 mt-1">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                </i>
                                                <span class="text-gray-700 fw-semibold fs-7" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                                    {{ $courseClass->description }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                    <!--end::Info-->

                                    <!--begin::Actions-->
                                    <div class="mt-auto">
                                        <form action="{{ route('enrollments.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="course_class_id" value="{{ $courseClass->id }}">
                                            <button type="submit" class="btn btn-success w-100 fw-bold">
                                                <i class="ki-duotone ki-check fs-2 me-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                Daftar Sekarang
                                            </button>
                                        </form>
                                    </div>
                                    <!--end::Actions-->
                                </div>
                            </div>
                        </div>
                        @empty
                        @endforelse
                    </div>

                    @if($availableClasses->hasPages())
                    <div class="d-flex justify-content-center mt-8">
                        {{ $availableClasses->links() }}
                    </div>
                    @endif
                    @else
                    <div class="card">
                        <div class="card-body text-center py-10">
                            <i class="ki-duotone ki-file-down fs-5x text-gray-400 mb-5">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <p class="text-gray-600 fs-5">Tidak ada kursus tersedia saat ini</p>
                        </div>
                    </div>
                    @endif
                </div>
                <!--end::Available Courses-->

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
        // Auto-hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);

        // Delete button handler
        $(document).on('click', '.btn-delete', function(e) {
            e.preventDefault();
            const formId = $(this).data('id');
            
            Swal.fire({
                title: 'Keluar dari Kursus?',
                text: 'Anda tidak akan bisa mengakses kursus ini lagi.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        });
    });
</script>
@endpush
