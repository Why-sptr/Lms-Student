<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseClass;
use Illuminate\Http\Request;

class CourseClassLookupController extends Controller
{
    public function byCourse(Course $course, Request $request)
    {
        $user = auth()->user();
        $query = CourseClass::where('course_id', $course->id);
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            $query->where('teacher_id', $user->getKey());
        }
        $classes = $query->orderBy('title')->get(['id','title']);
        return response()->json([
            'success' => true,
            'data' => $classes,
        ]);
    }
}
