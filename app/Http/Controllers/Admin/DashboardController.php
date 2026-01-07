<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Admin;
use App\Models\Course;
use App\Models\Teacher;
use App\Models\Enrollment;
use App\Models\Certificate;
use App\Models\CourseClass;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Statistics
        $totalUsers = User::count() + Teacher::count() + Admin::count();
        $totalStudents = User::count();
        $totalTeachers = Teacher::count();
        $totalCourses = Course::count();
        $totalEnrollments = Enrollment::count();
        $activeUsersToday = $this->getActiveUsersToday();

        // Growth calculations
        $lastMonthUsers = User::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
        $usersGrowth = $lastMonthUsers > 0 
            ? round((($totalStudents - $lastMonthUsers) / $lastMonthUsers) * 100, 1)
            : 0;

        $lastMonthCourses = Course::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
        $coursesGrowth = $totalCourses - $lastMonthCourses;

        // Popular courses
        $popularCourses = Course::withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($course) {
                return [
                    'title' => $course->title,
                    'slug' => $course->slug,
                    'enrollments_count' => $course->enrollments_count ?? 0,
                ];
            });

        // Recent activities
        $recentActivities = $this->getRecentActivities();

        return view('admins.dashboard', compact(
            'totalUsers',
            'totalStudents',
            'totalTeachers',
            'totalCourses',
            'totalEnrollments',
            'activeUsersToday',
            'usersGrowth',
            'coursesGrowth',
            'popularCourses',
            'recentActivities'
        ));
    }

    private function getActiveUsersToday()
    {
        // Count users who have enrollments created today or have recent activity
        $today = now()->startOfDay();
        
        $activeStudents = User::whereHas('enrollments', function ($query) use ($today) {
            $query->where('created_at', '>=', $today);
        })->count();

        $activeTeachers = Teacher::whereHas('courseClasses', function ($query) use ($today) {
            $query->where('updated_at', '>=', $today);
        })->count();

        $activeAdmins = Admin::where('updated_at', '>=', $today)->count();

        return $activeStudents + $activeTeachers + $activeAdmins;
    }

    private function getRecentActivities()
    {
        $activities = [];

        // Recent user registrations
        $recentUsersCount = User::where('created_at', '>=', now()->subHours(24))->count();
        if ($recentUsersCount > 0) {
            $latestUser = User::latest()->first();
            $hoursAgo = $latestUser ? now()->diffInHours($latestUser->created_at) : 0;
            $activities[] = [
                'icon' => 'profile-user',
                'icon_color' => 'info',
                'title' => $recentUsersCount . ' pengguna baru terdaftar',
                'time' => $this->formatTimeAgo($hoursAgo),
            ];
        }

        // Recent courses
        $recentCoursesCount = Course::where('created_at', '>=', now()->subDay())->count();
        if ($recentCoursesCount > 0) {
            $latestCourse = Course::latest()->first();
            $hoursAgo = $latestCourse ? now()->diffInHours($latestCourse->created_at) : 0;
            $activities[] = [
                'icon' => 'book',
                'icon_color' => 'success',
                'title' => $recentCoursesCount . ' mata kuliah baru ditambahkan',
                'time' => $this->formatTimeAgo($hoursAgo),
            ];
        }

        // Recent enrollments
        $recentEnrollmentsCount = Enrollment::where('created_at', '>=', now()->subDay())->count();
        if ($recentEnrollmentsCount > 0) {
            $latestEnrollment = Enrollment::latest()->first();
            $hoursAgo = $latestEnrollment ? now()->diffInHours($latestEnrollment->created_at) : 0;
            $activities[] = [
                'icon' => 'chart-simple',
                'icon_color' => 'primary',
                'title' => $recentEnrollmentsCount . ' pendaftaran baru',
                'time' => $this->formatTimeAgo($hoursAgo),
            ];
        }

        // Certificates issued
        $certificatesCount = Certificate::count();
        if ($certificatesCount > 0) {
            $latestCertificate = Certificate::latest()->first();
            $hoursAgo = $latestCertificate ? now()->diffInHours($latestCertificate->created_at) : 0;
            $activities[] = [
                'icon' => 'award',
                'icon_color' => 'warning',
                'title' => $certificatesCount . ' sertifikat telah diterbitkan',
                'time' => $this->formatTimeAgo($hoursAgo),
            ];
        }

        // If no activities, add default ones
        if (empty($activities)) {
            $activities = [
                [
                    'icon' => 'information',
                    'icon_color' => 'secondary',
                    'title' => 'Belum ada aktivitas terbaru',
                    'time' => 'Hari ini',
                ]
            ];
        }

        return array_slice($activities, 0, 5);
    }

    private function formatTimeAgo($hours)
    {
        if ($hours < 1) {
            $minutes = round($hours * 60);
            return $minutes . ' menit yang lalu';
        } elseif ($hours < 24) {
            return round($hours) . ' jam yang lalu';
        } else {
            $days = round($hours / 24);
            return $days . ' hari yang lalu';
        }
    }
}
