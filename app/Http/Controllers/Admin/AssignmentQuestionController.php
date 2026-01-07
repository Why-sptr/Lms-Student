<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentQuestion;
use App\Models\AssignmentOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssignmentQuestionController extends Controller
{
    protected function authorize(Assignment $assignment)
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
    }

    public function index(Assignment $assignment)
    {
        $this->authorize($assignment);
        $assignment->load(['questions.options']);
        return view('admins.assignments.questions.index', compact('assignment'));
    }

    public function create(Assignment $assignment)
    {
        $this->authorize($assignment);
        return view('admins.assignments.questions.create-edit', compact('assignment'));
    }

    public function store(Request $request, Assignment $assignment)
    {
        $this->authorize($assignment);

        $isMultipleChoice = $request->input('question_type') === 'MULTIPLE_CHOICE';
        $request->validate([
            'question_text' => 'required|string',
            'question_type' => 'required|in:MULTIPLE_CHOICE,ESSAY',
            'order_no' => 'required|integer|min:0',
            'options' => $isMultipleChoice ? 'required|array|min:2' : 'nullable|array',
            'options.*' => $isMultipleChoice ? 'required|string|max:500' : 'nullable|string|max:500',
            'correct_option' => $isMultipleChoice ? 'required|integer|min:0' : 'nullable|integer',
        ]);

        try {
            DB::beginTransaction();

            $question = AssignmentQuestion::create([
                'assignment_id' => $assignment->id,
                'question_text' => $request->question_text,
                'question_type' => $request->question_type,
                'order_no' => $request->order_no,
            ]);

            // Save options only for MULTIPLE_CHOICE
            if ($isMultipleChoice && $request->has('options')) {
                $options = $request->input('options');
                $correctIdx = (int) $request->input('correct_option', 0);
                
                foreach ($options as $idx => $optionText) {
                    if ($optionText) {
                        AssignmentOption::create([
                            'question_id' => $question->id,
                            'option_text' => $optionText,
                            'is_correct' => ($idx === $correctIdx) ? true : false,
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('admin.assignments.questions.index', $assignment->id)
                ->with('success', 'Soal berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menambahkan soal: ' . $e->getMessage());
        }
    }

    public function edit(Assignment $assignment, AssignmentQuestion $question)
    {
        $this->authorize($assignment);
        if ($question->assignment_id !== $assignment->id) {
            abort(404);
        }
        $question->load('options');
        return view('admins.assignments.questions.create-edit', compact('assignment', 'question'));
    }

    public function update(Request $request, Assignment $assignment, AssignmentQuestion $question)
    {
        $this->authorize($assignment);
        if ($question->assignment_id !== $assignment->id) {
            abort(404);
        }

        $isMultipleChoice = $request->input('question_type') === 'MULTIPLE_CHOICE';
        $request->validate([
            'question_text' => 'required|string',
            'question_type' => 'required|in:MULTIPLE_CHOICE,ESSAY',
            'order_no' => 'required|integer|min:0',
            'options' => $isMultipleChoice ? 'required|array|min:2' : 'nullable|array',
            'options.*' => $isMultipleChoice ? 'required|string|max:500' : 'nullable|string|max:500',
            'correct_option' => $isMultipleChoice ? 'required|integer|min:0' : 'nullable|integer',
        ]);

        try {
            DB::beginTransaction();

            $question->update([
                'question_text' => $request->question_text,
                'question_type' => $request->question_type,
                'order_no' => $request->order_no,
            ]);

            // Delete old options
            $question->options()->delete();

            // Save new options only for MULTIPLE_CHOICE
            if ($isMultipleChoice && $request->has('options')) {
                $options = $request->input('options');
                $correctIdx = (int) $request->input('correct_option', 0);
                
                foreach ($options as $idx => $optionText) {
                    if ($optionText) {
                        AssignmentOption::create([
                            'question_id' => $question->id,
                            'option_text' => $optionText,
                            'is_correct' => ($idx === $correctIdx) ? true : false,
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('admin.assignments.questions.index', $assignment->id)
                ->with('success', 'Soal berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui soal: ' . $e->getMessage());
        }
    }

    public function destroy(Assignment $assignment, AssignmentQuestion $question)
    {
        $this->authorize($assignment);
        if ($question->assignment_id !== $assignment->id) {
            abort(404);
        }

        try {
            $question->delete();
            return redirect()->route('admin.assignments.questions.index', $assignment->id)
                ->with('success', 'Soal berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus soal: ' . $e->getMessage());
        }
    }
}
