<?php

namespace App\Http\Controllers\Student;

use App\Models\Assignment;
use App\Models\Enrollment;
use App\Models\AssignmentSubmission;
use App\Models\AssignmentAnswer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    /**
     * Display assignments dari kelas yang di-enroll
     */
    public function index()
    {
        $student = auth()->user();

        // Ambil semua enrollment yang aktif dengan course class dan course
        $enrollments = Enrollment::where('student_id', $student->id)
            ->where('is_active', true)
            ->with(['courseClass.course', 'courseClass.assignments.questions'])
            ->get();

        // Kelompokkan berdasarkan course class
        $groupedAssignments = [];
        
        foreach ($enrollments as $enrollment) {
            $courseClass = $enrollment->courseClass;
            $course = $courseClass->course;
            
            $assignments = $courseClass->assignments->map(function ($assignment) use ($student) {
                $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
                    ->where('student_id', $student->id)
                    ->first();
                
                $assignment->submission = $submission;
                $assignment->is_submitted = (bool)$submission;
                $assignment->is_late = $submission && $assignment->due_date && $submission->submitted_at > $assignment->due_date;
                
                return $assignment;
            })->sortBy('due_date');
            
            if ($assignments->count() > 0) {
                $groupedAssignments[] = [
                    'course' => $course,
                    'courseClass' => $courseClass,
                    'assignments' => $assignments
                ];
            }
        }

        return view('students.assignments.index', compact('groupedAssignments'));
    }

    /**
     * Show assignment details
     */
    public function show($assignmentId)
    {
        $student = auth()->user();

        $assignment = Assignment::with([
            'courseClass.course',
            'questions.options'
        ])
        ->findOrFail($assignmentId);

        // Cek apakah assignment ada di kelas yang di-enroll
        $enrollment = Enrollment::where('student_id', $student->id)
            ->where('course_class_id', $assignment->course_class_id)
            ->where('is_active', true)
            ->firstOrFail();

        $submission = AssignmentSubmission::where('assignment_id', $assignmentId)
            ->where('student_id', $student->id)
            ->with('answers.option')
            ->first();

        $isSubmitted = (bool)$submission;
        $isLate = $submission && $assignment->due_date && $submission->submitted_at > $assignment->due_date;

        return view('students.assignments.show', compact('assignment', 'submission', 'isSubmitted', 'isLate'));
    }

    /**
     * Show form untuk submit assignment
     */
    public function submitForm($assignmentId)
    {
        $student = auth()->user();

        $assignment = Assignment::with([
            'courseClass.course',
            'questions.options'
        ])
        ->findOrFail($assignmentId);

        // Cek enrollment
        $enrollment = Enrollment::where('student_id', $student->id)
            ->where('course_class_id', $assignment->course_class_id)
            ->where('is_active', true)
            ->firstOrFail();

        // Cek apakah sudah submit
        $submission = AssignmentSubmission::where('assignment_id', $assignmentId)
            ->where('student_id', $student->id)
            ->first();

        if ($submission && $submission->status !== AssignmentSubmission::STATUS_SUBMITTED) {
            return redirect()->route('assignments.show', $assignmentId)
                ->with('error', 'Assignment sudah di-grade, tidak bisa di-submit lagi');
        }

        return view('students.assignments.work', compact('assignment', 'submission'));
    }

    /**
     * Submit assignment answer
     */
    public function submit(Request $request, $assignmentId)
    {
        $student = auth()->user();

        $assignment = Assignment::with('questions.options')
            ->findOrFail($assignmentId);

        // Cek enrollment
        $enrollment = Enrollment::where('student_id', $student->id)
            ->where('course_class_id', $assignment->course_class_id)
            ->where('is_active', true)
            ->firstOrFail();

        // Cek deadline
        if (now() > $assignment->due_date) {
            return redirect()->back()->with('error', 'Waktu pengumpulan sudah berakhir');
        }

        // Validasi answers
        $rules = [];
        foreach ($assignment->questions as $question) {
            $fieldName = 'question_' . $question->id;
            
            if ($question->question_type === 'MULTIPLE_CHOICE') {
                $rules[$fieldName] = 'required|exists:assignment_options,id';
            } else { // ESSAY
                $rules[$fieldName] = 'required|string|min:10';
            }
        }
        
        // Validasi file jika ada
        $rules['submission_file'] = 'nullable|file|mimes:pdf,doc,docx,txt,xls,xlsx,ppt,pptx|max:10240';

        $validated = $request->validate($rules);

        // Cek atau buat submission
        $submission = AssignmentSubmission::where('assignment_id', $assignmentId)
            ->where('student_id', $student->id)
            ->first();

        $submittedAt = now();
        $isLate = $assignment->due_date && $submittedAt > $assignment->due_date;

        if (!$submission) {
            $submission = AssignmentSubmission::create([
                'assignment_id' => $assignmentId,
                'student_id' => $student->id,
                'status' => $isLate 
                    ? AssignmentSubmission::STATUS_LATE 
                    : AssignmentSubmission::STATUS_SUBMITTED,
                'submitted_at' => $submittedAt,
            ]);
        } else {
            $submission->update([
                'status' => $isLate 
                    ? AssignmentSubmission::STATUS_LATE 
                    : AssignmentSubmission::STATUS_SUBMITTED,
                'submitted_at' => $submittedAt,
            ]);
            // Hapus answers lama
            $submission->answers()->delete();
        }

        // Handle file upload jika ada
        if ($request->hasFile('submission_file')) {
            // Hapus file lama jika ada
            if ($submission->file_path && \Storage::disk('public')->exists($submission->file_path)) {
                \Storage::disk('public')->delete($submission->file_path);
            }
            
            $file = $request->file('submission_file');
            $filename = time() . '_' . \Illuminate\Support\Str::slug($student->name) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('assignments/submissions', $filename, 'public');
            
            $submission->update(['file_path' => $path]);
        }

        // Simpan answers
        $score = 0;
        $totalQuestions = $assignment->questions->count();

        foreach ($assignment->questions as $question) {
            $fieldName = 'question_' . $question->id;
            $answer = $validated[$fieldName] ?? null;

            if ($question->question_type === 'MULTIPLE_CHOICE') {
                $optionId = $answer;
                $option = $question->options()->findOrFail($optionId);
                
                $isCorrect = $option->is_correct;
                if ($isCorrect) {
                    $score += ($assignment->max_score / $totalQuestions);
                }

                AssignmentAnswer::create([
                    'submission_id' => $submission->id,
                    'question_id' => $question->id,
                    'option_id' => $optionId,
                    'is_correct' => $isCorrect,
                ]);
            } else { // ESSAY
                AssignmentAnswer::create([
                    'submission_id' => $submission->id,
                    'question_id' => $question->id,
                    'answer_text' => $answer,
                ]);
            }
        }

        // Update score untuk MULTIPLE_CHOICE assignments (auto-grade)
        if ($assignment->question_type === 'MULTIPLE_CHOICE') {
            $submission->update([
                'score' => round($score, 2),
                'status' => AssignmentSubmission::STATUS_GRADED,
            ]);
        }

        return redirect()->route('assignments.show', $assignmentId)
            ->with('success', 'Assignment berhasil dikumpulkan');
    }

    /**
     * Update essay answer with feedback (for teachers)
     */
    public function gradeEssay(Request $request, $submissionId)
    {
        $validated = $request->validate([
            'score' => 'required|numeric|min:0',
            'feedback' => 'nullable|string',
        ]);

        $submission = AssignmentSubmission::findOrFail($submissionId);

        $submission->update([
            'score' => $validated['score'],
            'feedback' => $validated['feedback'],
            'status' => AssignmentSubmission::STATUS_GRADED,
        ]);

        return redirect()->back()->with('success', 'Nilai berhasil disimpan');
    }
}
