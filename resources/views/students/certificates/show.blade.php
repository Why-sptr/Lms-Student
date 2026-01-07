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
                    <a href="{{ route('certificates.index') }}" class="text-gray-600 text-hover-primary fw-semibold fs-6">
                        <i class="ki-duotone ki-arrow-left fs-3 me-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Kembali ke Sertifikat Saya
                    </a>
                </div>
                <!--end::Breadcrumb-->

                <!--begin::Certificate Preview-->
                <div class="card mb-6">
                    <div class="card-body p-10">
                        <!--begin::Certificate Design-->
                        <div class="border border-gray-400 rounded p-10" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
                            <div class="text-center mb-8">
                                <i class="ki-duotone ki-award fs-5x text-dark mb-4">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                </i>
                                <h1 class="text-dark fw-bold mb-3" style="font-size: 2.5rem;">SERTIFIKAT</h1>
                                <p class="text-gray-700 fw-semibold fs-5 mb-0">Penyelesaian Mata Kuliah</p>
                            </div>

                            <div class="separator border-dark my-8"></div>

                            <div class="text-center mb-8">
                                <p class="text-gray-700 fw-semibold fs-5 mb-4">Diberikan kepada:</p>
                                <h2 class="text-dark fw-bold mb-2" style="font-size: 2rem;">{{ $certificate['student_name'] }}</h2>
                                <p class="text-gray-600 fw-semibold fs-6 mb-5">NIM: {{ $certificate['student_id'] }}</p>
                                
                                <p class="text-gray-700 fw-semibold fs-5 mb-4">{{ $certificate['description'] }}</p>
                                
                                <div class="d-flex justify-content-center align-items-center gap-3 my-5">
                                    <span class="badge badge-light fs-4 fw-bold px-5 py-3">{{ $certificate['course_code'] }}</span>
                                    <span class="text-gray-700 fw-bold fs-4">|</span>
                                    <span class="text-dark fw-bold fs-4">{{ $certificate['course'] }}</span>
                                </div>

                                <p class="text-gray-700 fw-semibold fs-6 mb-2">Diterbitkan pada {{ \Carbon\Carbon::parse($certificate['issued_date'])->format('d F Y') }}</p>
                                <p class="text-gray-600 fw-semibold fs-7">No. Sertifikat: {{ $certificate['certificate_number'] }}</p>
                            </div>

                            <div class="separator border-dark my-8"></div>

                            <div class="row text-center">
                                <div class="col-6">
                                    <p class="text-gray-700 fw-semibold fs-6 mb-4">Dosen Pengampu</p>
                                    <div style="height: 60px;"></div>
                                    <p class="text-dark fw-bold fs-6 mb-0">{{ $certificate['lecturer'] }}</p>
                                </div>
                                <div class="col-6">
                                    <p class="text-gray-700 fw-semibold fs-6 mb-4">Dekan</p>
                                    <div style="height: 60px;"></div>
                                    <p class="text-dark fw-bold fs-6 mb-0">{{ $certificate['dean'] }}</p>
                                </div>
                            </div>
                        </div>
                        <!--end::Certificate Design-->
                    </div>
                </div>
                <!--end::Certificate Preview-->

                <!--begin::Actions-->
                <div class="card">
                    <div class="card-body">
                        <div class="row g-5">
                            <div class="col-md-6">
                                <a href="{{ route('certificates.download', $certificate['id']) }}" class="btn btn-dark w-100 py-4 fw-bold fs-5">
                                    <i class="ki-duotone ki-exit-down fs-2 me-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Unduh Sertifikat (PDF)
                                </a>
                            </div>
                            <div class="col-md-6">
                                <button class="btn btn-light-primary w-100 py-4 fw-bold fs-5" data-bs-toggle="modal" data-bs-target="#kt_modal_share">
                                    <i class="ki-duotone ki-share fs-2 me-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Bagikan Sertifikat
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Actions-->

            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
</div>
<!--end::Main-->

<!--begin::Modal Share-->
<div class="modal fade" id="kt_modal_share" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="fw-bold text-dark">Bagikan Sertifikat</h2>
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </div>
            </div>
            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                <p class="text-gray-700 fw-semibold fs-6 mb-5">Bagikan sertifikat Anda ke media sosial atau salin link</p>
                
                <div class="d-flex flex-column gap-3 mb-5">
                    <a href="#" class="btn btn-light-primary w-100 text-start">
                        <i class="ki-duotone ki-facebook fs-2 me-3">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Bagikan ke Facebook
                    </a>
                    <a href="#" class="btn btn-light-info w-100 text-start">
                        <i class="ki-duotone ki-twitter fs-2 me-3">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Bagikan ke Twitter
                    </a>
                    <a href="#" class="btn btn-light-success w-100 text-start">
                        <i class="ki-duotone ki-whatsapp fs-2 me-3">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Bagikan ke WhatsApp
                    </a>
                </div>

                <div class="separator my-5"></div>

                <div>
                    <label class="form-label fw-bold text-dark fs-6 mb-3">Link Sertifikat</label>
                    <div class="input-group">
                        <input type="text" class="form-control" value="{{ url()->current() }}" readonly id="certificateLink">
                        <button class="btn btn-primary" type="button" onclick="copyCertificateLink()">
                            <i class="ki-duotone ki-copy fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Salin
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Modal Share-->

@push('js')
<script>
function copyCertificateLink() {
    var copyText = document.getElementById("certificateLink");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copyText.value);
    
    // Show success message
    Swal.fire({
        text: "Link berhasil disalin!",
        icon: "success",
        buttonsStyling: false,
        confirmButtonText: "Ok",
        customClass: {
            confirmButton: "btn btn-primary"
        }
    });
}
</script>
@endpush
@endsection
