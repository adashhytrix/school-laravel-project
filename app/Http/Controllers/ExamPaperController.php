<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamPaper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ExamPaperController extends Controller
{
    public function index(Request $request): View
    {
        $papers = ExamPaper::with('exam.schoolClass')
            ->when($request->search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhereHas('exam', function ($examQuery) use ($search) {
                        $examQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('subject', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('papers.index', compact('papers'));
    }

    public function create(): View
    {
        $exams = Exam::with('schoolClass')->orderByDesc('exam_date')->get();

        return view('papers.create', compact('exams'));
    }

    public function store(Request $request): RedirectResponse
    {
        ExamPaper::create($this->validatedData($request));

        return redirect()->route('papers.index')->with('success', 'Question paper created successfully.');
    }

    public function show(ExamPaper $paper): View
    {
        $paper->load('exam.schoolClass');

        return view('papers.show', compact('paper'));
    }

    public function edit(ExamPaper $paper): View
    {
        $paper->load('exam.schoolClass');
        $exams = Exam::with('schoolClass')->orderByDesc('exam_date')->get();

        return view('papers.edit', compact('paper', 'exams'));
    }

    public function update(Request $request, ExamPaper $paper): RedirectResponse
    {
        $paper->update($this->validatedData($request));

        return redirect()->route('papers.show', $paper)->with('success', 'Question paper updated successfully.');
    }

    public function destroy(ExamPaper $paper): RedirectResponse
    {
        $paper->delete();

        return redirect()->route('papers.index')->with('success', 'Question paper deleted successfully.');
    }

    public function print(ExamPaper $paper): View
    {
        $paper->load('exam.schoolClass');

        return view('papers.print', compact('paper'));
    }

    private function validatedData(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'exam_id' => 'required|exists:exams,id',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'title' => 'required|string|max:150',
            'instructions' => 'nullable|string|max:5000',
            'questions' => 'required|array|min:1|max:50',
            'questions.*.text' => 'required|string|max:3000',
            'questions.*.marks' => 'required|numeric|min:0.01|max:9999',
            'questions.*.type' => 'required|in:written,multiple_choice',
            'questions.*.options' => 'sometimes|array|size:4',
            'questions.*.options.*' => 'nullable|string|max:500',
            'questions.*.correct_options' => 'sometimes|array|min:1|max:4',
            'questions.*.correct_options.*' => 'required|integer|between:0,3|distinct',
        ]);

        $validator->after(function ($validator) use ($request) {
            if ($validator->errors()->any()) {
                return;
            }

            foreach ($request->input('questions') as $index => $question) {
                if ($question['type'] !== 'multiple_choice') {
                    continue;
                }

                foreach (range(0, 3) as $optionIndex) {
                    if (trim((string) ($question['options'][$optionIndex] ?? '')) === '') {
                        $validator->errors()->add(
                            "questions.{$index}.options.{$optionIndex}",
                            'Each multiple-choice question must have four non-empty options.'
                        );
                    }
                }

                if (empty($question['correct_options'])) {
                    $validator->errors()->add(
                        "questions.{$index}.correct_options",
                        'Select at least one correct answer.'
                    );
                }
            }

            if ($validator->errors()->any()) {
                return;
            }

            $exam = Exam::findOrFail($request->input('exam_id'));
            $questionTotal = collect($request->input('questions'))
                ->sum(fn (array $question) => (float) $question['marks']);

            if (round($questionTotal, 2) !== round((float) $exam->total_marks, 2)) {
                $validator->errors()->add(
                    'questions',
                    'Question marks must add up to the scheduled exam total of '.rtrim(rtrim(number_format($exam->total_marks, 2), '0'), '.').'.'
                );
            }
        });

        $data = $validator->validate();
        $data['questions'] = array_map(function (array $question): array {
            if ($question['type'] !== 'multiple_choice') {
                unset($question['options']);
                unset($question['correct_options']);
            } else {
                $question['correct_options'] = array_map('intval', $question['correct_options']);
            }

            return $question;
        }, $data['questions']);

        return $data;
    }
}
