<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentAnswer;
use App\Models\AssignmentQuestion;
use App\Models\AssignmentSubmission;
use App\Models\Enrollment;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;

class AssignmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $student = $this->studentFrom($request);
        if (! $student) {
            return ApiResponse::error('Endpoint ini hanya tersedia untuk student.', 403);
        }

        $studentId = $student->getAuthIdentifier();
        $enrollments = Enrollment::query()
            ->where('student_id', $studentId)
            ->where('is_active', true)
            ->whereHas('courseClass.course')
            ->with([
                'courseClass.course',
                'courseClass.assignments.questions',
                'courseClass.assignments.submissions' => fn (Relation $query) => $query->where('student_id', $studentId),
            ])
            ->get();

        $groups = [];

        foreach ($enrollments as $enrollment) {
            $courseClass = $enrollment->courseClass;
            if (! $courseClass || ! $courseClass->course) {
                continue;
            }

            $assignments = $courseClass->assignments
                ->map(function (Assignment $assignment) {
                    $submission = $assignment->submissions->first();
                    $assignment->unsetRelation('submissions');
                    $assignment->setAttribute('submission', $submission);
                    $assignment->setAttribute('is_submitted', (bool) $submission);
                    $assignment->setAttribute(
                        'is_late',
                        $submission
                            && $assignment->due_date
                            && $submission->submitted_at
                            && $submission->submitted_at->gt($assignment->due_date)
                    );

                    return $assignment;
                })
                ->sortBy(fn (Assignment $assignment) => $assignment->due_date?->getTimestamp() ?? PHP_INT_MAX)
                ->values();

            if ($assignments->isNotEmpty()) {
                $groups[] = [
                    'course' => $courseClass->course,
                    'course_class' => $courseClass,
                    'assignments' => $assignments,
                ];
            }
        }

        return ApiResponse::success('Daftar tugas berhasil diambil.', [
            'groups' => $groups,
        ]);
    }

    public function show(Request $request, string $assignmentId): JsonResponse
    {
        $student = $this->studentFrom($request);
        if (! $student) {
            return ApiResponse::error('Endpoint ini hanya tersedia untuk student.', 403);
        }

        $assignment = $this->findEnrolledAssignment($student, $assignmentId, [
            'courseClass.course',
            'questions.options',
        ]);
        $submission = AssignmentSubmission::query()
            ->where('assignment_id', $assignmentId)
            ->where('student_id', $student->getAuthIdentifier())
            ->with('answers.option')
            ->first();

        $this->hideAnswerKeys($assignment);
        $this->hideSubmissionAnswerKeys($submission);

        $isLate = $submission
            && $assignment->due_date
            && $submission->submitted_at
            && $submission->submitted_at->gt($assignment->due_date);

        return ApiResponse::success('Detail tugas berhasil diambil.', [
            'assignment' => $assignment,
            'submission' => $submission,
            'is_submitted' => (bool) $submission,
            'is_late' => (bool) $isLate,
        ]);
    }

    public function submitForm(Request $request, string $assignmentId): JsonResponse
    {
        $student = $this->studentFrom($request);
        if (! $student) {
            return ApiResponse::error('Endpoint ini hanya tersedia untuk student.', 403);
        }

        $assignment = $this->findEnrolledAssignment($student, $assignmentId, [
            'courseClass.course',
            'questions.options',
        ]);
        $submission = AssignmentSubmission::query()
            ->where('assignment_id', $assignmentId)
            ->where('student_id', $student->getAuthIdentifier())
            ->with('answers.option')
            ->first();

        if ($submission && $submission->status !== AssignmentSubmission::STATUS_SUBMITTED) {
            return ApiResponse::error('Tugas sudah dinilai atau terlambat dan tidak dapat dikirim ulang.', 409);
        }

        $this->hideAnswerKeys($assignment);
        $this->hideSubmissionAnswerKeys($submission);

        return ApiResponse::success('Data pengerjaan tugas berhasil diambil.', [
            'assignment' => $assignment,
            'submission' => $submission,
        ]);
    }

    public function update(Request $request, string $assignmentId): JsonResponse
    {
        return $this->submit($request, $assignmentId, true);
    }

    public function destroySubmission(Request $request, string $assignmentId): JsonResponse
    {
        $student = $this->studentFrom($request);
        if (! $student) {
            return ApiResponse::error('Endpoint ini hanya tersedia untuk student.', 403);
        }

        $assignment = $this->findEnrolledAssignment($student, $assignmentId, []);
        $submission = AssignmentSubmission::query()
            ->where('assignment_id', $assignmentId)
            ->where('student_id', $student->getAuthIdentifier())
            ->firstOrFail();

        if ($assignment->due_date && now()->gt($assignment->due_date)) {
            return ApiResponse::error('Submission hanya dapat dihapus sebelum deadline.', 409);
        }

        if ($submission->status !== AssignmentSubmission::STATUS_SUBMITTED) {
            return ApiResponse::error('Submission yang sudah dinilai atau terlambat tidak dapat dihapus.', 409);
        }

        $submissionId = $submission->id;
        $filePath = $submission->file_path;

        DB::transaction(function () use ($submission) {
            $submission->answers()->delete();
            $submission->delete();
        });

        if ($filePath && ! Storage::disk('public')->delete($filePath)) {
            Log::warning('Unable to remove deleted assignment submission upload.', [
                'file_path' => $filePath,
            ]);
        }

        return ApiResponse::success('Submission berhasil dihapus.', [
            'submission_id' => $submissionId,
        ]);
    }

    public function submit(Request $request, string $assignmentId, bool $updateOnly = false): JsonResponse
    {
        $student = $this->studentFrom($request);
        if (! $student) {
            return ApiResponse::error('Endpoint ini hanya tersedia untuk student.', 403);
        }

        $assignment = $this->findEnrolledAssignment($student, $assignmentId, [
            'questions.options',
        ]);

        if ($assignment->due_date && now()->gt($assignment->due_date)) {
            return ApiResponse::error('Waktu pengumpulan sudah berakhir.', 409);
        }

        $submission = AssignmentSubmission::query()
            ->where('assignment_id', $assignmentId)
            ->where('student_id', $student->getAuthIdentifier())
            ->first();

        if ($updateOnly && ! $submission) {
            return ApiResponse::error('Submission tidak ditemukan.', 404);
        }

        if ($submission && $submission->status !== AssignmentSubmission::STATUS_SUBMITTED) {
            return ApiResponse::error('Tugas sudah dinilai atau terlambat dan tidak dapat dikirim ulang.', 409);
        }

        $rules = [];
        foreach ($assignment->questions as $question) {
            $fieldName = 'question_'.$question->id;

            if ($question->question_type === AssignmentQuestion::QUESTION_TYPE_MULTIPLE_CHOICE) {
                $rules[$fieldName] = [
                    'required',
                    Rule::exists('assignment_options', 'id')->where('question_id', $question->id),
                ];
            } else {
                $rules[$fieldName] = ['required', 'string', 'min:10'];
            }
        }
        $rules['submission_file'] = [
            'nullable',
            'file',
            'mimes:pdf,doc,docx,txt,xls,xlsx,ppt,pptx',
            'max:10240',
        ];

        $validated = $request->validate($rules);
        $newFilePath = null;
        if ($request->hasFile('submission_file')) {
            $newFilePath = $request->file('submission_file')->store('assignments/submissions', 'public');
            if (! $newFilePath) {
                throw new RuntimeException('Unable to store assignment submission file.');
            }
        }

        $oldFilePath = $submission?->file_path;
        $isNewSubmission = ! $submission;

        try {
            $submission = DB::transaction(function () use (
                $assignment,
                $student,
                $submission,
                $validated,
                $newFilePath
            ) {
                $submittedAt = now();
                $isLate = $assignment->due_date && $submittedAt->gt($assignment->due_date);

                if (! $submission) {
                    $submission = AssignmentSubmission::create([
                        'assignment_id' => $assignment->id,
                        'student_id' => $student->getAuthIdentifier(),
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
                    $submission->answers()->delete();
                }

                $score = 0;
                $totalQuestions = $assignment->questions->count();
                $pointsPerQuestion = $totalQuestions > 0
                    ? $assignment->max_score / $totalQuestions
                    : 0;
                $allQuestionsMultipleChoice = $totalQuestions > 0
                    && $assignment->questions->every(
                        fn (AssignmentQuestion $question) => $question->question_type
                            === AssignmentQuestion::QUESTION_TYPE_MULTIPLE_CHOICE
                    );

                foreach ($assignment->questions as $question) {
                    $fieldName = 'question_'.$question->id;
                    $answer = $validated[$fieldName] ?? null;

                    if ($question->question_type === AssignmentQuestion::QUESTION_TYPE_MULTIPLE_CHOICE) {
                        $option = $question->options->firstWhere('id', $answer);
                        if (! $option) {
                            throw new RuntimeException('Validated assignment option is no longer available.');
                        }

                        $isCorrect = (bool) $option->is_correct;
                        if ($isCorrect) {
                            $score += $pointsPerQuestion;
                        }

                        AssignmentAnswer::create([
                            'submission_id' => $submission->id,
                            'question_id' => $question->id,
                            'option_id' => $option->id,
                            'is_correct' => $isCorrect,
                        ]);
                    } else {
                        AssignmentAnswer::create([
                            'submission_id' => $submission->id,
                            'question_id' => $question->id,
                            'answer_text' => $answer,
                        ]);
                    }
                }

                if ($allQuestionsMultipleChoice) {
                    $submission->update([
                        'score' => round($score, 2),
                        'status' => AssignmentSubmission::STATUS_GRADED,
                    ]);
                }

                if ($newFilePath) {
                    $submission->update(['file_path' => $newFilePath]);
                }

                return $submission->load('answers.option');
            });
        } catch (\Throwable $exception) {
            if ($newFilePath && ! Storage::disk('public')->delete($newFilePath)) {
                Log::warning('Unable to remove failed assignment submission upload.', [
                    'file_path' => $newFilePath,
                ]);
            }

            throw $exception;
        }

        if ($newFilePath && $oldFilePath && ! Storage::disk('public')->delete($oldFilePath)) {
            Log::warning('Unable to remove replaced assignment submission upload.', [
                'file_path' => $oldFilePath,
            ]);
        }

        $this->hideSubmissionAnswerKeys($submission);

        return ApiResponse::success(
            'Tugas berhasil dikumpulkan.',
            ['submission' => $submission],
            $isNewSubmission ? 201 : 200
        );
    }

    private function studentFrom(Request $request): ?User
    {
        $user = $request->user();

        return $user instanceof User ? $user : null;
    }

    private function findEnrolledAssignment(User $student, string $assignmentId, array $relations): Assignment
    {
        $assignment = Assignment::query()
            ->with($relations)
            ->findOrFail($assignmentId);

        Enrollment::query()
            ->where('student_id', $student->getAuthIdentifier())
            ->where('course_class_id', $assignment->course_class_id)
            ->where('is_active', true)
            ->firstOrFail();

        return $assignment;
    }

    private function hideAnswerKeys(Assignment $assignment): void
    {
        foreach ($assignment->questions as $question) {
            foreach ($question->options as $option) {
                $option->makeHidden('is_correct');
            }
        }
    }

    private function hideSubmissionAnswerKeys(?AssignmentSubmission $submission): void
    {
        if (! $submission) {
            return;
        }

        foreach ($submission->answers as $answer) {
            $answer->makeHidden('is_correct');
            $answer->option?->makeHidden('is_correct');
        }
    }
}
