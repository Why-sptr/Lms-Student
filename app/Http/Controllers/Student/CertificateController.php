<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CertificateController extends Controller
{
    /**
     * Display a listing of certificates.
     */
    public function index()
    {
        // Dummy data for certificates
        $certificates = [
            [
                'id' => 1,
                'title' => 'Sertifikat Pemrograman Web Lanjut',
                'course' => 'Pemrograman Web Lanjut',
                'course_code' => 'TIF301',
                'type' => 'completion',
                'description' => 'Telah menyelesaikan mata kuliah Pemrograman Web Lanjut dengan nilai B+',
                'issued_date' => '2024-06-15',
                'certificate_number' => 'CERT/2024/TIF301/001',
                'grade' => 'B+',
            ],
        ];

        $totalCertificates = count($certificates);

        return view('students.certificates.index', compact('certificates', 'totalCertificates'));
    }

    /**
     * Display the specified certificate.
     */
    public function show($id)
    {
        // Dummy data for single certificate
        $certificate = [
            'id' => $id,
            'title' => 'Sertifikat Pemrograman Web Lanjut',
            'course' => 'Pemrograman Web Lanjut',
            'course_code' => 'TIF301',
            'type' => 'completion',
            'description' => 'Telah menyelesaikan mata kuliah Pemrograman Web Lanjut dengan nilai B+',
            'issued_date' => '2024-06-15',
            'certificate_number' => 'CERT/2024/TIF301/001',
            'grade' => 'B+',
            'student_name' => 'Ahmad Fauzi',
            'student_id' => '2021110001',
            'lecturer' => 'Dr. Budi Santoso, M.Kom',
            'dean' => 'Prof. Dr. Ir. Siti Aminah, M.T.',
        ];

        return view('students.certificates.show', compact('certificate'));
    }

    /**
     * Download the certificate as PDF.
     */
    public function download($id)
    {
        // This would generate and download PDF
        // For now, just redirect back
        return redirect()->back()->with('success', 'Sertifikat berhasil diunduh');
    }
}
