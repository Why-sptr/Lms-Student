<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Admin;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\CourseClass;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class StatisticsController extends Controller
{
    public function index()
    {
        // Cache statistik untuk 5 menit untuk meningkatkan performa
        $cacheKey = 'admin_statistics_' . Carbon::now()->format('YmdHi');
        
        $data = Cache::remember($cacheKey, 300, function () {
            return $this->generateStatistics();
        });

        return view('admins.statistics.index', $data);
    }

    private function generateStatistics()
    {
        // Statistik pengguna dari tabel terpisah
        // Teacher dari tabel teachers, Admin dari tabel admins, Student dari tabel users
        $teacherCount = Teacher::count();
        $studentCount = User::count(); // User adalah mahasiswa
        $adminCount = Admin::count();
        $totalUsers = $teacherCount + $studentCount + $adminCount;
        
        // Pengguna aktif (aktif dalam 7 hari terakhir dari semua tabel)
        $activeUsers = User::where('updated_at', '>=', Carbon::now()->subDays(7))->count() +
                       Teacher::where('updated_at', '>=', Carbon::now()->subDays(7))->count() +
                       Admin::where('updated_at', '>=', Carbon::now()->subDays(7))->count();

        // Hitung pertumbuhan enrollment (bandingkan bulan ini vs bulan lalu)
        $currentMonthEnrollments = Enrollment::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        
        $lastMonthEnrollments = Enrollment::whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->count();
        
        $enrollmentGrowth = 0;
        if ($lastMonthEnrollments > 0) {
            $enrollmentGrowth = round((($currentMonthEnrollments - $lastMonthEnrollments) / $lastMonthEnrollments) * 100, 1);
        }

        $stats = [
            'total_users' => $totalUsers,
            'dosen_count' => $teacherCount,
            'mahasiswa_count' => $studentCount,
            'total_courses' => Course::where('status', 'PUBLISHED')->count(),
            'total_enrollments' => Enrollment::count(),
            'active_users' => $activeUsers,
            'enrollment_growth' => $enrollmentGrowth,
        ];

        // Distribusi pengguna
        $distribution = [
            'mahasiswa' => $studentCount,
            'dosen' => $teacherCount,
            'admin' => $adminCount,
        ];

        // Aktivitas bulanan (pendaftaran enrollment per bulan dalam 5 bulan terakhir)
        $monthlyData = Enrollment::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
        ->where('created_at', '>=', Carbon::now()->subMonths(5))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthly_activity = [];
        
        foreach ($monthlyData as $data) {
            $monthly_activity[$monthNames[$data->month - 1]] = $data->count;
        }

        // Jika tidak ada data, gunakan 5 bulan terakhir dengan nilai 0
        if (empty($monthly_activity)) {
            for ($i = 4; $i >= 0; $i--) {
                $month = Carbon::now()->subMonths($i);
                $monthly_activity[$monthNames[$month->month - 1]] = 0;
            }
        }

        // Statistik pendaftaran
        $enrollmentPerCourse = Enrollment::select('course_class_id', DB::raw('COUNT(*) as count'))
            ->groupBy('course_class_id')
            ->pluck('count');

        $enrollment_stats = [
            'avg_per_course' => $enrollmentPerCourse->avg() ? round($enrollmentPerCourse->avg()) : 0,
            'highest' => $enrollmentPerCourse->max() ?? 0,
            'lowest' => $enrollmentPerCourse->min() ?? 0,
        ];

        // Mata kuliah populer (berdasarkan jumlah enrollment)
        $popularCourses = CourseClass::withCount('enrollments')
            ->with('course')
            ->orderBy('enrollments_count', 'desc')
            ->take(5)
            ->get();

        $popular_courses = $popularCourses->map(function ($courseClass) {
            return [
                'name' => $courseClass->course->title ?? 'N/A',
                'code' => $courseClass->title ?? 'N/A',
                'students' => $courseClass->enrollments_count,
            ];
        })->toArray();

        // Jika tidak ada data, berikan array kosong
        if (empty($popular_courses)) {
            $popular_courses = [];
        }

        return compact(
            'stats',
            'distribution',
            'monthly_activity',
            'enrollment_stats',
            'popular_courses'
        );
    }

    public function exportReport(Request $request)
    {
        // Logic untuk export report
        return response()->json(['message' => 'Report exported successfully']);
    }

    /**
     * Clear statistics cache
     */
    public function clearCache()
    {
        Cache::flush();
        return response()->json(['message' => 'Statistics cache cleared successfully']);
    }
}
