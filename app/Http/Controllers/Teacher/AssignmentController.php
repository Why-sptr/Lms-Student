<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\CourseClass;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssignmentController extends Controller
{
    /**
     * Display a listing of all assignments for the teacher.
     */
    public function index(Request $request)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        $query = Assignment::with(['courseClass.course'])
            ->whereHas('courseClass', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            });
        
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
        
        $assignments = $query->orderBy('created_at', 'desc')->paginate(10);
        
        // Get classes for filter dropdown
        $classes = CourseClass::where('teacher_id', $teacher->id)
            ->with('course')
            ->get();
        
        return view('teacher.assignments.index', compact('assignments', 'classes'));
    }

    /**
     * Show the form for creating a new assignment.
     */
    public function create($classId)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        // Verify teacher owns this class
        $courseClass = CourseClass::where('id', $classId)
            ->where('teacher_id', $teacher->id)
            ->firstOrFail();
        
        return view('teacher.assignments.create', compact('courseClass'));
    }

    /**
     * Store a newly created assignment in storage.
     */
    public function store(Request $request, $classId)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        // Verify teacher owns this class
        $courseClass = CourseClass::where('id', $classId)
            ->where('teacher_id', $teacher->id)
            ->firstOrFail();
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'question_type' => 'required|in:ASSIGNMENT,QUIZ,EXAM',
            'due_date' => 'nullable|date',
            'max_score' => 'required|integer|min:1',
            'order_no' => 'nullable|integer|min:0',
        ]);
        
        try {
            DB::beginTransaction();
            
            $data = [
                'course_class_id' => $courseClass->id,
                'title' => $request->title,
                'description' => $request->description,
                'question_type' => $request->question_type,
                'due_date' => $request->due_date,
                'max_score' => $request->max_score,
                'order_no' => $request->order_no ?? 0,
            ];
            
            Assignment::create($data);
            
            DB::commit();
            return redirect()
                ->route('teacher.classes.show', $classId)
                ->with('success', 'Assignment berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menambahkan assignment: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified assignment.
     */
    public function edit($id)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        $assignment = Assignment::with('courseClass')
            ->whereHas('courseClass', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            })
            ->findOrFail($id);
        
        return view('teacher.assignments.edit', compact('assignment'));
    }

    /**
     * Update the specified assignment in storage.
     */
    public function update(Request $request, $id)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        $assignment = Assignment::with('courseClass')
            ->whereHas('courseClass', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            })
            ->findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'question_type' => 'required|in:ASSIGNMENT,QUIZ,EXAM',
            'due_date' => 'nullable|date',
            'max_score' => 'required|integer|min:1',
            'order_no' => 'nullable|integer|min:0',
        ]);
        
        try {
            DB::beginTransaction();
            
            $data = [
                'title' => $request->title,
                'description' => $request->description,
                'question_type' => $request->question_type,
                'due_date' => $request->due_date,
                'max_score' => $request->max_score,
                'order_no' => $request->order_no ?? $assignment->order_no,
            ];
            
            $assignment->update($data);
            
            DB::commit();
            return redirect()
                ->route('teacher.classes.show', $assignment->course_class_id)
                ->with('success', 'Assignment berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui assignment: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified assignment from storage.
     */
    public function destroy($id)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        $assignment = Assignment::with('courseClass')
            ->whereHas('courseClass', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            })
            ->findOrFail($id);
        
        $classId = $assignment->course_class_id;
        
        try {
            $assignment->delete();
            
            return redirect()
                ->route('teacher.classes.show', $classId)
                ->with('success', 'Assignment berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus assignment: ' . $e->getMessage());
        }
    }

    /**
     * Display submissions for the specified assignment.
     */
    public function submissions($id)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        $assignment = Assignment::with([
            'courseClass',
            'submissions.student'
        ])
        ->whereHas('courseClass', function ($q) use ($teacher) {
            $q->where('teacher_id', $teacher->id);
        })
        ->findOrFail($id);
        
        $submissions = $assignment->submissions->map(function ($submission) {
            return [
                'id' => $submission->id,
                'student_name' => $submission->student->name,
                'student_nim' => $submission->student->nim,
                'submitted_at' => $submission->submitted_at ? \Carbon\Carbon::parse($submission->submitted_at)->format('d M Y H:i') : '-',
                'score' => $submission->score,
                'status' => $submission->status,
                'attachment' => $submission->attachment_path,
            ];
        });
        
        return view('teacher.assignments.submissions', compact('assignment', 'submissions'));
    }

    /**
     * Show the assignment details.
     */
    public function show($id)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        $assignment = Assignment::with([
            'courseClass.course',
            'courseClass.enrollments',
            'questions.options',
            'submissions.student',
            'submissions.answers.question',
            'submissions.answers.option'
        ])
        ->whereHas('courseClass', function ($q) use ($teacher) {
            $q->where('teacher_id', $teacher->id);
        })
        ->findOrFail($id);
        
        return view('teacher.assignments.show', compact('assignment'));
    }

    /**
     * Grade a submission.
     */
    public function gradeSubmission(Request $request, $id)
    {
        if (!Auth::guard('teacher')->check()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk dosen.');
        }
        
        $teacher = Auth::guard('teacher')->user();
        
        $submission = AssignmentSubmission::with('assignment.courseClass')
            ->whereHas('assignment.courseClass', function ($q) use ($teacher) {
                $q->where('teacher_id', $teacher->id);
            })
            ->findOrFail($id);
        
        $request->validate([
            'score' => 'required|numeric|min:0|max:' . $submission->assignment->max_score,
            'feedback' => 'nullable|string',
        ]);
        
        try {
            $submission->update([
                'score' => $request->score,
                'feedback' => $request->feedback,
                'status' => 'GRADED',
            ]);
            
            return redirect()
                ->back()
                ->with('success', 'Nilai berhasil disimpan');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menyimpan nilai: ' . $e->getMessage());
        }
    }
}
