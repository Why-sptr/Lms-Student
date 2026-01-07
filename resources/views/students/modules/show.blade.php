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
                
                <!--begin::Breadcrumb-->
                <div class="mb-6">
                    <a href="{{ route('courses.show', $courseClass->id) }}" class="text-gray-600 text-hover-primary fw-semibold fs-6">
                        <i class="ki-duotone ki-arrow-left fs-3 me-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Kembali ke {{ $courseClass->title }}
                    </a>
                </div>
                <!--end::Breadcrumb-->

                <!--begin::Header-->
                <div class="card mb-8">
                    <div class="card-body p-8">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div class="flex-grow-1">
                                <span class="badge badge-light-primary me-2 mb-3">Materi Pembelajaran</span>
                                <h1 class="text-dark fw-bold fs-2x mb-3">{{ $module->title }}</h1>
                                <p class="text-gray-600 fw-semibold fs-6 mb-0">{{ $courseClass->course->title }}</p>
                            </div>
                            <div class="text-end">
                                <span class="badge badge-light-info fw-bold fs-6">
                                    <i class="ki-duotone ki-file me-1">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    {{ $module->type }}
                                </span>
                            </div>
                        </div>

                        <div class="separator my-6"></div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <i class="ki-duotone ki-calendar fs-2x text-gray-600 me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <div>
                                        <span class="text-gray-600 fw-semibold d-block fs-7">Ditambahkan</span>
                                        <span class="text-dark fw-bold fs-6">{{ $module->created_at->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                            @if($module->attachment)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <i class="ki-duotone ki-file-down fs-2x text-info me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <div>
                                        <span class="text-gray-600 fw-semibold d-block fs-7">File Attachment</span>
                                        <a href="{{ route('modules.download', $module->id) }}" class="text-info fw-bold fs-6">
                                            {{ basename($module->attachment) }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <!--end::Header-->

                <!--begin::Content-->
                <div class="row g-6">
                    <!--begin::Main Content-->
                    <div class="col-lg-8">
                        <!--begin::Module Content-->
                        <div class="card mb-6">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title fw-bold text-dark fs-3">Isi Materi</h3>
                            </div>
                            <div class="card-body">
                                @if($module->type === 'TEXT')
                                    <div class="prose prose-lg max-w-none">
                                        {!! nl2br(e($module->content)) !!}
                                    </div>
                                @elseif($module->type === 'DOCUMENT')
                                    <div class="alert alert-light-info">
                                        <i class="ki-duotone ki-file-text fs-2x text-info mb-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <div class="mt-2">
                                            <p class="fw-semibold text-gray-700 mb-2">Ini adalah materi berbentuk dokumen</p>
                                            <p class="text-gray-600 mb-3">Silakan download file attachment untuk melihat konten lengkap</p>
                                            @if($module->attachment)
                                                <a href="{{ route('modules.download', $module->id) }}" class="btn btn-sm btn-info">
                                                    <i class="ki-duotone ki-download-2 me-1">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                    Download
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    @if($module->content)
                                    <hr class="my-6">
                                    <p class="text-gray-600 fs-6 mb-0">{{ $module->content }}</p>
                                    @endif
                                @elseif($module->type === 'VIDEO')
                                    @if(strpos($module->content, 'youtube.com') !== false || strpos($module->content, 'youtu.be') !== false)
                                        <div class="ratio ratio-16x9 mb-4">
                                            <iframe class="embed-responsive-item" src="{{ preg_replace('/^(.*?)(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]+).*$/', 'https://www.youtube.com/embed/$2', $module->content) }}" 
                                                    allowfullscreen="" loading="lazy"></iframe>
                                        </div>
                                    @else
                                        <video width="100%" height="auto" controls>
                                            <source src="{{ asset($module->content) }}" type="video/mp4">
                                            Browser Anda tidak mendukung video
                                        </video>
                                    @endif
                                    @if($module->attachment)
                                    <div class="alert alert-light-info mt-6">
                                        <i class="ki-duotone ki-file-down me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Tersedia file materi tambahan:
                                        <a href="{{ route('modules.download', $module->id) }}" class="ms-2 fw-bold">
                                            {{ basename($module->attachment) }}
                                        </a>
                                    </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                        <!--end::Module Content-->
                    </div>
                    <!--end::Main Content-->

                    <!--begin::Sidebar-->
                    <div class="col-lg-4">
                        <!--begin::Navigation Card-->
                        <div class="card mb-6 sticky-top">
                            <div class="card-body">
                                <h4 class="text-dark fw-bold fs-5 mb-4">Navigasi Materi</h4>
                                
                                @if($prevModule || $nextModule)
                                    <div class="d-flex flex-column gap-3">
                                        @if($prevModule)
                                            <a href="{{ route('modules.show', $prevModule->id) }}" class="btn btn-light-primary">
                                                <i class="ki-duotone ki-arrow-left me-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                Materi Sebelumnya
                                                <br>
                                                <small class="fw-normal">{{ Str::limit($prevModule->title, 30) }}</small>
                                            </a>
                                        @endif

                                        @if($nextModule)
                                            <a href="{{ route('modules.show', $nextModule->id) }}" class="btn btn-light-success">
                                                Materi Selanjutnya
                                                <i class="ki-duotone ki-arrow-right ms-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <br>
                                                <small class="fw-normal">{{ Str::limit($nextModule->title, 30) }}</small>
                                            </a>
                                        @endif
                                    </div>
                                @else
                                    <p class="text-gray-600 mb-0">Tidak ada materi lain dalam kursus ini</p>
                                @endif
                            </div>
                        </div>
                        <!--end::Navigation Card-->

                        <!--begin::Module List Card-->
                        <div class="card">
                            <div class="card-header border-0 pt-6">
                                <h3 class="card-title fw-bold text-dark">Daftar Materi</h3>
                            </div>
                            <div class="card-body py-0">
                                <div class="timeline timeline-border-left pt-0 pb-6">
                                    @foreach($allModules as $item)
                                    <div class="timeline-item">
                                        <div class="timeline-line w-40px"></div>
                                        <div class="timeline-icon symbol symbol-circle symbol-40px {{ $item->id === $module->id ? 'bg-info' : 'bg-light-primary' }}">
                                            <div class="symbol-label">
                                                @if($item->type === 'TEXT')
                                                    <i class="ki-duotone ki-document fs-2 text-{{ $item->id === $module->id ? 'white' : 'primary' }}">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                @elseif($item->type === 'VIDEO')
                                                    <i class="ki-duotone ki-play fs-2 text-{{ $item->id === $module->id ? 'white' : 'primary' }}">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                @else
                                                    <i class="ki-duotone ki-folder fs-2 text-{{ $item->id === $module->id ? 'white' : 'primary' }}">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="timeline-content pb-5">
                                            @if($item->id === $module->id)
                                                <span class="fw-bold text-dark">{{ $item->title }}</span>
                                                <p class="text-gray-600 fs-8 mt-1">Sedang dibaca</p>
                                            @else
                                                <a href="{{ route('modules.show', $item->id) }}" class="fw-semibold text-primary text-hover-info">
                                                    {{ $item->title }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <!--end::Module List Card-->
                    </div>
                    <!--end::Sidebar-->
                </div>
                <!--end::Content-->

            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
</div>
<!--end::Main-->
@endsection
