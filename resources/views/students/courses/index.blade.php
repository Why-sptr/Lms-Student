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
                    <div class="mb-8">
                        <h1 class="text-dark fw-bold fs-2x mb-2">Kursus Saya</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">{{ $enrolledClasses->total() }} kursus terdaftar</p>
                    </div>
                    <!--end::Header-->

                    <!--begin::Search-->
                    <div class="mb-8 d-flex gap-5">
                        <div class="position-relative w-50">
                            <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4"
                                style="top: 50%; transform: translateY(-50%);">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" id="searchInput" class="form-control form-control-solid ps-12"
                                placeholder="Cari kursus..." style="background-color: #F3F4F6;" />
                        </div>
                        <a href="{{ route('enrollments.index') }}" class="btn btn-primary">
                            <i class="ki-duotone ki-plus fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Cari Kursus Baru
                        </a>
                    </div>
                    <!--end::Search-->

                    <!--begin::Courses Grid-->
                    <div class="row g-6 g-xl-9" id="courseClassesGrid">
                        @forelse($enrolledClasses as $enrollment)
                            <!--begin::Course Card-->
                            <div class="col-md-6 col-xl-4 course-class-item" data-title="{{ strtolower($enrollment->courseClass->title) }}" data-course="{{ strtolower($enrollment->courseClass->course->title) }}">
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
                                    <!--begin::Card Body-->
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

                                        <!--begin::Progress-->
                                        @php
                                            $progressPercentage = $enrollment->progress_percentage ?? 0;
                                        @endphp
                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="text-gray-700 fw-semibold fs-7">Progress</span>
                                                <span class="text-gray-700 fw-bold fs-7">{{ $progressPercentage }}%</span>
                                            </div>
                                            <div class="progress h-6px">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $progressPercentage }}%"></div>
                                            </div>
                                        </div>
                                        <!--end::Progress-->

                                        <!--begin::Actions-->
                                        <div class="mt-auto">
                                            <a href="{{ route('courses.show', $enrollment->courseClass->id) }}"
                                                class="btn btn-dark w-100 fw-bold">
                                                Lihat Detail
                                            </a>
                                        </div>
                                        <!--end::Actions-->
                                    </div>
                                    <!--end::Card Body-->
                                </div>
                            </div>
                            <!--end::Course Card-->
                        @empty
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body text-center py-10">
                                        <i class="ki-duotone ki-information-5 fs-5x text-gray-400 mb-3">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                        <p class="text-gray-600 fs-5 mb-4">Anda belum mendaftar di kursus manapun</p>
                                        <a href="{{ route('enrollments.index') }}" class="btn btn-primary">
                                            <i class="ki-duotone ki-plus fs-3 me-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Cari dan Daftar Kursus
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    <!--end::Courses Grid-->

                    <!--begin::Pagination-->
                    @if($enrolledClasses->hasPages())
                    <div class="d-flex justify-content-center mt-8">
                        {{ $enrolledClasses->links() }}
                    </div>
                    @endif
                    <!--end::Pagination-->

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
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const courseItems = document.querySelectorAll('.course-class-item');
        
        courseItems.forEach(item => {
            const title = item.getAttribute('data-title');
            const course = item.getAttribute('data-course');
            
            if (title.includes(searchTerm) || course.includes(searchTerm)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>
@endpush
