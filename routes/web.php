<?php

use App\Http\Controllers\Student\AssignmentController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Controllers\Student\CourseController;
use App\Http\Controllers\Student\GradeController;
use App\Http\Controllers\Student\EnrollmentController;
use App\Http\Controllers\Student\ModuleController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\CourseClassController as TeacherCourseClassController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\StatisticsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;

// Redirect to appropriate dashboard
Route::get('/', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }

    if (Auth::guard('teacher')->check()) {
        return redirect()->route('teacher.dashboard');
    }

    if (Auth::guard('web')->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth:web,teacher,admin');

// Protected Routes for Students
Route::middleware('auth:web')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Student\DashboardController::class, 'index'])->name('dashboard');
    
    // Enrollment Routes
    Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
    Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');
    Route::get('/enrollments/{enrollment}', [EnrollmentController::class, 'show'])->name('enrollments.show');
    
    // Courses Routes
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{courseClass}', [CourseController::class, 'show'])->name('courses.show');
    
    // Modules Routes
    Route::get('/modules/{module}', [ModuleController::class, 'show'])->name('modules.show');
    Route::get('/modules/{module}/download', [ModuleController::class, 'downloadAttachment'])->name('modules.download');
    
    // Assignments Routes
    Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
    Route::get('/assignments/{assignment}/work', [AssignmentController::class, 'submitForm'])->name('assignments.submitForm');
    Route::post('/assignments/{assignment}/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');
    
    // Grades Routes
    Route::get('/grades', [GradeController::class, 'index'])->name('grades.index');
    Route::get('/grades/{id}', [GradeController::class, 'show'])->name('grades.show');
    
    // Certificates Routes
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{id}', [CertificateController::class, 'show'])->name('certificates.show');
    Route::get('/certificates/{id}/download', [CertificateController::class, 'download'])->name('certificates.download');
});

// Teacher Routes
Route::middleware('auth:teacher')->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
    
    // Course Classes Routes
    Route::get('/classes', [TeacherCourseClassController::class, 'index'])->name('classes.index');
    Route::get('/classes/{id}', [TeacherCourseClassController::class, 'show'])->name('classes.show');
    Route::get('/classes/{id}/settings', [TeacherCourseClassController::class, 'settings'])->name('classes.settings');
    Route::put('/classes/{id}/settings', [TeacherCourseClassController::class, 'updateSettings'])->name('classes.settings.update');
    
    // Materials Routes
    Route::get('/materials', [App\Http\Controllers\Teacher\ModuleController::class, 'index'])->name('materials.index');
    Route::get('/classes/{classId}/materials/create', [App\Http\Controllers\Teacher\ModuleController::class, 'create'])->name('materials.create');
    Route::post('/classes/{classId}/materials', [App\Http\Controllers\Teacher\ModuleController::class, 'store'])->name('materials.store');
    Route::get('/materials/{id}/edit', [App\Http\Controllers\Teacher\ModuleController::class, 'edit'])->name('materials.edit');
    Route::put('/materials/{id}', [App\Http\Controllers\Teacher\ModuleController::class, 'update'])->name('materials.update');
    Route::delete('/materials/{id}', [App\Http\Controllers\Teacher\ModuleController::class, 'destroy'])->name('materials.destroy');
    
    // Assignments Routes
    Route::get('/assignments', [App\Http\Controllers\Teacher\AssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/classes/{classId}/assignments/create', [App\Http\Controllers\Teacher\AssignmentController::class, 'create'])->name('assignments.create');
    Route::post('/classes/{classId}/assignments', [App\Http\Controllers\Teacher\AssignmentController::class, 'store'])->name('assignments.store');
    Route::get('/assignments/{id}', [App\Http\Controllers\Teacher\AssignmentController::class, 'show'])->name('assignments.show');
    Route::get('/assignments/{id}/edit', [App\Http\Controllers\Teacher\AssignmentController::class, 'edit'])->name('assignments.edit');
    Route::put('/assignments/{id}', [App\Http\Controllers\Teacher\AssignmentController::class, 'update'])->name('assignments.update');
    Route::delete('/assignments/{id}', [App\Http\Controllers\Teacher\AssignmentController::class, 'destroy'])->name('assignments.destroy');
    Route::get('/assignments/{id}/submissions', [App\Http\Controllers\Teacher\AssignmentController::class, 'submissions'])->name('assignments.submissions');
    Route::put('/submissions/{id}/grade', [App\Http\Controllers\Teacher\AssignmentController::class, 'gradeSubmission'])->name('submissions.grade');
    
    // Assignment Questions Routes (for Quiz/Exam)
    Route::resource('assignments.questions', App\Http\Controllers\Teacher\AssignmentQuestionController::class)->except(['show']);
    
    // Students Routes
    Route::get('/students/{enrollmentId}', [App\Http\Controllers\Teacher\StudentController::class, 'show'])->name('students.show');
    
    // Grades Routes
    Route::get('/grades', [App\Http\Controllers\Teacher\GradeController::class, 'index'])->name('grades.index');
    Route::get('/grades/{id}', [App\Http\Controllers\Teacher\GradeController::class, 'show'])->name('grades.show');
});

// Admin Routes
Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // User Management Routes
    Route::post('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::resource('users', UserManagementController::class);
    
    // Statistics Routes
    Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics.index');
    Route::post('/statistics/export', [StatisticsController::class, 'exportReport'])->name('statistics.export');
    
    // Learning Report Routes
    Route::get('/learning-reports', [App\Http\Controllers\Admin\LearningReportController::class, 'index'])->name('learning-reports.index');
    Route::get('/learning-reports/{id}', [App\Http\Controllers\Admin\LearningReportController::class, 'show'])->name('learning-reports.show');
    Route::post('/learning-reports/export', [App\Http\Controllers\Admin\LearningReportController::class, 'export'])->name('learning-reports.export');
    
    // Role Management Routes
    Route::resource('roles', App\Http\Controllers\Admin\RoleController::class);
    
    // Permission Management Routes
    Route::post('/permissions/initialize', [App\Http\Controllers\Admin\PermissionController::class, 'initializePermissions'])->name('permissions.initialize');
    Route::resource('permissions', App\Http\Controllers\Admin\PermissionController::class);
    
    // Course Category Management Routes
    Route::resource('course-categories', App\Http\Controllers\Admin\CourseCategoryController::class);
    
    // Course Management Routes
    Route::resource('courses', App\Http\Controllers\Admin\CourseController::class);

});

// Modules & Assignments Management (Admin + Teacher access)
Route::middleware('auth:admin,teacher')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('modules', App\Http\Controllers\Admin\ModuleController::class);
    Route::resource('assignments', App\Http\Controllers\Admin\AssignmentController::class);
    Route::resource('assignments.questions', App\Http\Controllers\Admin\AssignmentQuestionController::class)->except(['show']);
    Route::get('courses/{course}/classes', [App\Http\Controllers\Admin\CourseClassController::class, 'byCourse'])->name('courses.classes');
    Route::resource('course-classes', App\Http\Controllers\Admin\CourseClassController::class)->except(['show']);
});
