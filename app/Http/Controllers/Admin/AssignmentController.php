<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\CourseClass;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Assignment::with(['courseClass.course', 'courseClass.teacher']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('class')) {
            $query->where('course_class_id', $request->input('class'));
        }

        if ($request->filled('type')) {
            $query->where('question_type', $request->input('type'));
        }

        // If teacher, restrict to their classes
        $user = auth()->user();
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            $query->whereHas('courseClass', function ($q) use ($user) {
                $q->where('teacher_id', $user->getKey());
            });
        }

        $assignments = $query->orderBy('created_at', 'desc')->paginate(10);

        // Classes list for filter
        $classesQuery = CourseClass::query();
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            $classesQuery->where('teacher_id', $user->getKey());
        }
        $classes = $classesQuery->with('course')->get();

        return view('admins.assignments.index', compact('assignments', 'classes'));
    }

    public function create()
    {
        $user = auth()->user();
        $classesQuery = CourseClass::with('course');
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            $classesQuery->where('teacher_id', $user->getKey());
        }
        $classes = $classesQuery->orderBy('title')->get();
        return view('admins.assignments.create-edit', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_class_id' => 'required|exists:course_classes,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'question_type' => 'required|in:ASSIGNMENT,QUIZ,EXAM',
            'due_date' => 'nullable|date',
            'max_score' => 'required|integer|min:1',
            'order_no' => 'required|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->only(['course_class_id', 'title', 'description', 'question_type', 'due_date', 'max_score', 'order_no']);
            Assignment::create($data);

            DB::commit();
            return redirect()->route('admin.assignments.index')->with('success', 'Assignment berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menambahkan assignment: ' . $e->getMessage());
        }
    }

    public function edit(Assignment $assignment)
    {
        $user = auth()->user();
        if (!$assignment->relationLoaded('courseClass')) {
            $assignment->load('courseClass.course');
        }
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            if (!$assignment->courseClass || $assignment->courseClass->teacher_id !== $user->getKey()) {
                abort(403);
            }
        }
        $classesQuery = CourseClass::with('course');
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            $classesQuery->where('teacher_id', $user->getKey());
        }
        $classes = $classesQuery->orderBy('title')->get();
        return view('admins.assignments.create-edit', compact('assignment','classes'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        $user = auth()->user();
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            if (!$assignment->relationLoaded('courseClass')) {
                $assignment->load('courseClass');
            }
            if (!$assignment->courseClass || $assignment->courseClass->teacher_id !== $user->getKey()) {
                abort(403);
            }
        }

        $request->validate([
            'course_class_id' => 'required|exists:course_classes,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'question_type' => 'required|in:ASSIGNMENT,QUIZ,EXAM',
            'due_date' => 'nullable|date',
            'max_score' => 'required|integer|min:1',
            'order_no' => 'required|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->only(['course_class_id', 'title', 'description', 'question_type', 'due_date', 'max_score', 'order_no']);
            $assignment->update($data);

            DB::commit();
            return redirect()->route('admin.assignments.index')->with('success', 'Assignment berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui assignment: ' . $e->getMessage());
        }
    }

    public function destroy(Assignment $assignment)
    {
        $user = auth()->user();
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            if (!$assignment->relationLoaded('courseClass')) {
                $assignment->load('courseClass');
            }
            if (!$assignment->courseClass || $assignment->courseClass->teacher_id !== $user->getKey()) {
                abort(403);
            }
        }

        try {
            $assignment->delete();
            return redirect()->route('admin.assignments.index')->with('success', 'Assignment berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus assignment: ' . $e->getMessage());
        }
    }

    public function show(Assignment $assignment)
    {
        $assignment->load(['courseClass.course', 'courseClass.enrollments', 'questions.options', 'submissions.student', 'submissions.answers.question', 'submissions.answers.option']);
        return view('admins.assignments.show', compact('assignment'));
    }

    public function gradeSubmission(Request $request, Assignment $assignment, $submissionId)
    {
        $request->validate([
            'score' => 'required|numeric|min:0|max:' . $assignment->max_score,
            'feedback' => 'nullable|string',
        ]);

        $submission = \App\Models\AssignmentSubmission::findOrFail($submissionId);
        
        // Verify submission belongs to this assignment
        if ($submission->assignment_id !== $assignment->id) {
            abort(403, 'Submission tidak sesuai dengan assignment');
        }

        // Check teacher authorization
        $user = auth()->user();
        if ($user && get_class($user) === \App\Models\Teacher::class) {
            if (!$assignment->relationLoaded('courseClass')) {
                $assignment->load('courseClass');
            }
            if (!$assignment->courseClass || $assignment->courseClass->teacher_id !== $user->getKey()) {
                abort(403);
            }
        }

        try {
            $submission->update([
                'score' => $request->score,
                'feedback' => $request->feedback,
                'status' => \App\Models\AssignmentSubmission::STATUS_GRADED,
            ]);

            return redirect()->back()->with('success', 'Nilai berhasil disimpan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan nilai: ' . $e->getMessage());
        }
    }
}
