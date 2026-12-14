<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $student = $request->user();
        if (! $student instanceof User) {
            return ApiResponse::error('Endpoint ini hanya tersedia untuk student.', 403);
        }

        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);
        $search = trim((string) ($filters['search'] ?? ''));
        $perPage = (int) ($filters['per_page'] ?? 12);

        $enrolledClasses = $student->enrollments()
            ->where('is_active', true)
            ->with([
                'courseClass.course',
                'courseClass.teacher',
                'courseClass.modules',
                'courseClass.assignments',
            ])
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->whereHas('courseClass', function (Builder $courseClassQuery) use ($search) {
                    $searchPattern = '%'.$search.'%';

                    $courseClassQuery
                        ->where('title', 'like', $searchPattern)
                        ->orWhereHas('course', function (Builder $courseQuery) use ($searchPattern) {
                            $courseQuery
                                ->where('title', 'like', $searchPattern)
                                ->orWhere('slug', 'like', $searchPattern);
                        })
                        ->orWhereHas('teacher', function (Builder $teacherQuery) use ($searchPattern) {
                            $teacherQuery->where('name', 'like', $searchPattern);
                        });
                });
            })
            ->paginate($perPage);

        if ($search !== '' && $enrolledClasses->total() === 0) {
            return ApiResponse::error('Kursus yang dicari tidak ditemukan.', 404);
        }

        return ApiResponse::success('Daftar kursus berhasil diambil.', [
            'items' => $enrolledClasses->items(),
            'pagination' => [
                'current_page' => $enrolledClasses->currentPage(),
                'per_page' => $enrolledClasses->perPage(),
                'total' => $enrolledClasses->total(),
                'last_page' => $enrolledClasses->lastPage(),
                'from' => $enrolledClasses->firstItem(),
                'to' => $enrolledClasses->lastItem(),
            ],
        ]);
    }

    public function show(Request $request, string $courseClassId): JsonResponse
    {
        $student = $request->user();
        if (! $student instanceof User) {
            return ApiResponse::error('Endpoint ini hanya tersedia untuk student.', 403);
        }

        $enrollment = Enrollment::query()
            ->where('student_id', $student->getAuthIdentifier())
            ->where('course_class_id', $courseClassId)
            ->where('is_active', true)
            ->with([
                'courseClass.course',
                'courseClass.teacher',
            ])
            ->firstOrFail();

        $courseClass = $enrollment->courseClass;
        if (! $courseClass) {
            return ApiResponse::error('Kelas kursus tidak ditemukan.', 404);
        }

        $modules = $courseClass->modules()
            ->orderBy('order_no')
            ->get();

        $assignments = $courseClass->assignments()
            ->with('questions')
            ->orderByDesc('created_at')
            ->get();

        return ApiResponse::success('Detail kursus berhasil diambil.', [
            'enrollment' => $enrollment,
            'course_class' => $courseClass,
            'modules' => $modules,
            'assignments' => $assignments,
        ]);
    }
}
