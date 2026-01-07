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
                        <h1 class="text-dark fw-bold fs-2x mb-2">Kelas yang Saya Ampu</h1>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">{{ count($courseClasses) }} kelas semester ini</p>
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
                                placeholder="Cari kelas..." style="background-color: #F3F4F6;" />
                        </div>
                    </div>
                    <!--end::Search-->

                    <!--begin::Courses Grid-->
                    <div class="row g-6 g-xl-9" id="courseClassesGrid">
                        @forelse($courseClasses as $class)
                            <!--begin::Course Card-->
                            <div class="col-md-6 col-xl-4 course-class-item" data-title="{{ strtolower($class['title']) }}" data-course="{{ strtolower($class['course_title']) }}">
                                <div class="card h-100 border border-gray-300">
                                    <!--begin::Card Header with Image-->
                                    @if($class['course_thumbnail'])
                                        <div class="card-header min-h-150px bgi-position-center bgi-size-cover" style="background-image: url('{{ asset('storage/' . $class['course_thumbnail']) }}')">
                                            <div class="card-toolbar">
                                                @if($class['status'] === 'ACTIVE')
                                                    <span class="badge badge-success">Aktif</span>
                                                @else
                                                    <span class="badge badge-secondary">Tidak Aktif</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                    <!--end::Card Header-->
                                    
                                    <!--begin::Card Body-->
                                    <div class="card-body d-flex flex-column">
                                        <!--begin::Status Badge (if no image)-->
                                        @if(!$class['course_thumbnail'])
                                            <div class="mb-3">
                                                @if($class['status'] === 'ACTIVE')
                                                    <span class="badge badge-success">Aktif</span>
                                                @else
                                                    <span class="badge badge-secondary">Tidak Aktif</span>
                                                @endif
                                            </div>
                                        @endif
                                        <!--end::Status Badge-->

                                        <!--begin::Title-->
                                        <a href="{{ route('teacher.classes.show', $class['id']) }}"
                                            class="text-dark text-hover-primary fw-bold fs-3 mb-2 d-block">
                                            {{ $class['title'] }}
                                        </a>
                                        <!--end::Title-->

                                        <!--begin::Course Name-->
                                        <div class="mb-4">
                                            <span class="badge badge-light-primary fw-semibold fs-6">{{ $class['course_slug'] }}</span>
                                            <span class="text-gray-700 fw-semibold fs-6 d-block mt-2">{{ $class['course_title'] }}</span>
                                        </div>
                                        <!--end::Course Name-->

                                        <!--begin::Separator-->
                                        <div class="separator separator-dashed mb-4"></div>
                                        <!--end::Separator-->

                                        <!--begin::Info-->
                                        <div class="mb-6">
                                            @if($class['start_date'] && $class['end_date'])
                                                <div class="d-flex align-items-center mb-3">
                                                    <i class="ki-duotone ki-calendar fs-4 text-gray-600 me-3">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                    <span class="text-gray-700 fw-semibold fs-6">
                                                        {{ \Carbon\Carbon::parse($class['start_date'])->format('d M Y') }} - 
                                                        {{ \Carbon\Carbon::parse($class['end_date'])->format('d M Y') }}
                                                    </span>
                                                </div>
                                            @endif
                                            <div class="d-flex align-items-center mb-3">
                                                <i class="ki-duotone ki-profile-user fs-4 text-gray-600 me-3">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    <span class="path4"></span>
                                                </i>
                                                <span class="text-gray-700 fw-semibold fs-6">
                                                    {{ $class['students_count'] }}/{{ $class['max_students'] }} mahasiswa
                                                </span>
                                            </div>
                                            @if($class['description'])
                                                <div class="d-flex align-items-start">
                                                    <i class="ki-duotone ki-text fs-4 text-gray-600 me-3 mt-1">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                        <span class="path3"></span>
                                                    </i>
                                                    <span class="text-gray-700 fw-semibold fs-7" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                                        {{ $class['description'] }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                        <!--end::Info-->

                                        <!--begin::Actions-->
                                        <div class="mt-auto">
                                            <a href="{{ route('teacher.classes.show', $class['id']) }}"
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
                                        <p class="text-gray-600 fs-5 mb-0">Anda belum mengampu kelas manapun</p>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    <!--end::Courses Grid-->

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
