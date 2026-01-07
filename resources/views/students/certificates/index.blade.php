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
                <div class="mb-6">
                    <h1 class="text-dark fw-bold fs-2x mb-2">Sertifikat Saya</h1>
                    <p class="text-gray-600 fw-semibold fs-6 mb-0">{{ $totalCertificates }} sertifikat yang telah diterbitkan</p>
                </div>
                <!--end::Header-->

                @if($totalCertificates > 0)
                <!--begin::Certificates Grid-->
                <div class="row g-6">
                    @foreach($certificates as $certificate)
                    <!--begin::Certificate Card-->
                    <div class="col-lg-6">
                        <div class="card border border-gray-300 h-100">
                            <!--begin::Card Header-->
                            <div class="card-header bg-light text-center py-10">
                                <i class="ki-duotone ki-award fs-5x text-dark mb-4">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                </i>
                                <h3 class="text-dark fw-bold fs-3 mb-2">{{ $certificate['title'] }}</h3>
                                <span class="badge badge-dark fw-bold fs-6 px-4 py-2">Penyelesaian Mata Kuliah</span>
                            </div>
                            <!--end::Card Header-->

                            <!--begin::Card Body-->
                            <div class="card-body">
                                <p class="text-gray-700 fw-semibold fs-6 mb-5">{{ $certificate['description'] }}</p>

                                <div class="d-flex align-items-center mb-4">
                                    <i class="ki-duotone ki-calendar fs-2x text-gray-600 me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <div>
                                        <span class="text-gray-600 fw-semibold d-block fs-7">Diterbitkan</span>
                                        <span class="text-dark fw-bold fs-6">{{ \Carbon\Carbon::parse($certificate['issued_date'])->format('d F Y') }}</span>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center mb-5">
                                    <i class="ki-duotone ki-badge fs-2x text-gray-600 me-3">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                        <span class="path5"></span>
                                    </i>
                                    <div>
                                        <span class="text-gray-600 fw-semibold d-block fs-7">No. Sertifikat</span>
                                        <span class="text-dark fw-bold fs-6">{{ $certificate['certificate_number'] }}</span>
                                    </div>
                                </div>

                                <div class="separator my-5"></div>

                                <div class="d-flex gap-3">
                                    <a href="{{ route('certificates.download', $certificate['id']) }}" class="btn btn-dark flex-fill fw-bold">
                                        <i class="ki-duotone ki-exit-down fs-2 me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Unduh
                                    </a>
                                    <a href="{{ route('certificates.show', $certificate['id']) }}" class="btn btn-light-primary flex-fill fw-bold">
                                        <i class="ki-duotone ki-share fs-2 me-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Bagikan
                                    </a>
                                </div>
                            </div>
                            <!--end::Card Body-->
                        </div>
                    </div>
                    <!--end::Certificate Card-->
                    @endforeach
                </div>
                <!--end::Certificates Grid-->
                @else
                <!--begin::Empty State-->
                <div class="card border border-gray-300">
                    <div class="card-body text-center py-20">
                        <i class="ki-duotone ki-award fs-5x text-gray-400 mb-5">
                            <span class="path1"></span>
                            <span class="path2"></span>
                            <span class="path3"></span>
                        </i>
                        <h3 class="text-gray-700 fw-bold fs-3 mb-3">Belum Ada Sertifikat</h3>
                        <p class="text-gray-600 fw-semibold fs-6 mb-0">Selesaikan mata kuliah untuk mendapatkan sertifikat</p>
                    </div>
                </div>
                <!--end::Empty State-->
                @endif

            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
</div>
<!--end::Main-->
@endsection
