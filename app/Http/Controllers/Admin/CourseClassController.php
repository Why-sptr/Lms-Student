<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseClass;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseClassController extends Controller
{
    // List all course classes (admin master data)
    public function index(Request $request)
    {
        $query = CourseClass::query()->with(['course','teacher']);
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }
        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }
        $classes = $query->orderBy('created_at','desc')->paginate(15);
        $courses = Course::orderBy('title')->get(['id','title']);
        $teachers = Teacher::orderBy('name')->get(['id','name']);
        return view('admins.course-classes.index', compact('classes','courses','teachers'));
    }

    public function create()
    {
        $courses = Course::orderBy('title')->get(['id','title']);
        $teachers = Teacher::orderBy('name')->get(['id','name']);
        return view('admins.course-classes.create-edit', [
            'courses' => $courses,
            'teachers' => $teachers,
            'courseClass' => null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => ['required', Rule::exists('courses','id')],
            'teacher_id' => ['nullable', Rule::exists('teachers','id')],
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'start_date' => ['nullable','date'],
            'end_date' => ['nullable','date','after_or_equal:start_date'],
            'max_student' => ['nullable','integer','min:1'],
            'status' => ['required', Rule::in([CourseClass::STATUS_ACTIVE, CourseClass::STATUS_INACTIVE])],
        ]);
        $class = CourseClass::create($data);
        return redirect()->route('admin.course-classes.index')->with('success','Kelas kursus berhasil dibuat');
    }

    public function edit(CourseClass $courseClass)
    {
        $courses = Course::orderBy('title')->get(['id','title']);
        $teachers = Teacher::orderBy('name')->get(['id','name']);
        return view('admins.course-classes.create-edit', compact('courseClass','courses','teachers'));
    }

    public function update(Request $request, CourseClass $courseClass)
    {
        $data = $request->validate([
            'course_id' => ['required', Rule::exists('courses','id')],
            'teacher_id' => ['nullable', Rule::exists('teachers','id')],
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'start_date' => ['nullable','date'],
            'end_date' => ['nullable','date','after_or_equal:start_date'],
            'max_student' => ['nullable','integer','min:1'],
            'status' => ['required', Rule::in([CourseClass::STATUS_ACTIVE, CourseClass::STATUS_INACTIVE])],
        ]);
        $courseClass->update($data);
        return redirect()->route('admin.course-classes.index')->with('success','Kelas kursus berhasil diperbarui');
    }

    public function destroy(CourseClass $courseClass)
    {
        // Optional: safeguard if related modules/assignments exist
        $courseClass->delete();
        return redirect()->route('admin.course-classes.index')->with('success','Kelas kursus berhasil dihapus');
    }

    // AJAX: list classes by course for module/assignment forms (admin + teacher)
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
