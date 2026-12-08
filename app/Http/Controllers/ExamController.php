<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(Request $request): View
    {
        $exams = Exam::with('schoolClass')
            ->when($request->search, function ($q, $search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%");
            })
            ->when($request->type, fn ($q, $type) => $q->where('type', $type))
            ->when($request->class_id, fn ($q, $id) => $q->where('school_class_id', $id))
            ->latest('exam_date')
            ->paginate(10)
            ->withQueryString();

        $classes = SchoolClass::orderBy('name')->get();

        return view('exams.index', compact('exams', 'classes'));
    }

    public function create(): View
    {
        $classes = SchoolClass::orderBy('name')->get();

        return view('exams.create', compact('classes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'subject' => 'required|string|max:100',
            'school_class_id' => 'required|exists:school_classes,id',
            'exam_date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'total_marks' => 'required|numeric|min:1',
            'pass_marks' => 'required|numeric|min:0|lte:total_marks',
            'type' => 'required|in:midterm,final,quiz,assignment',
            'description' => 'nullable|string',
        ]);

        Exam::create($data);

        return redirect()->route('exams.index')->with('success', 'Exam created successfully.');
    }

    public function show(Exam $exam): View
    {
        $exam->load(['schoolClass', 'results.student']);

        return view('exams.show', compact('exam'));
    }

    public function edit(Exam $exam): View
    {
        $classes = SchoolClass::orderBy('name')->get();

        return view('exams.edit', compact('exam', 'classes'));
    }

    public function update(Request $request, Exam $exam): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'subject' => 'required|string|max:100',
            'school_class_id' => 'required|exists:school_classes,id',
            'exam_date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'total_marks' => 'required|numeric|min:1',
            'pass_marks' => 'required|numeric|min:0|lte:total_marks',
            'type' => 'required|in:midterm,final,quiz,assignment',
            'description' => 'nullable|string',
        ]);

        if ($exam->papers()->exists() && round((float) $data['total_marks'], 2) !== round((float) $exam->total_marks, 2)) {
            throw ValidationException::withMessages([
                'total_marks' => 'The total marks cannot be changed while this exam has a question paper.',
            ]);
        }

        $exam->update($data);

        return redirect()->route('exams.index')->with('success', 'Exam updated successfully.');
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        $exam->delete();

        return redirect()->route('exams.index')->with('success', 'Exam deleted successfully.');
    }

    public function results(Exam $exam): View
    {
        $exam->load('schoolClass');
        $students = Student::where('school_class_id', $exam->school_class_id)
            ->where('status', 'active')
            ->orderBy('first_name')
            ->get();

        $existing = ExamResult::where('exam_id', $exam->id)->pluck('marks_obtained', 'student_id');

        return view('exams.results', compact('exam', 'students', 'existing'));
    }

    public function storeResults(Request $request, Exam $exam): RedirectResponse
    {
        $data = $request->validate([
            'marks' => 'required|array',
            'marks.*' => 'nullable|numeric|min:0|max:'.$exam->total_marks,
        ]);

        foreach ($data['marks'] as $studentId => $marks) {
            if ($marks === null || $marks === '') {
                continue;
            }

            $percentage = ((float) $marks / (float) $exam->total_marks) * 100;

            ExamResult::updateOrCreate(
                [
                    'exam_id' => $exam->id,
                    'student_id' => $studentId,
                ],
                [
                    'marks_obtained' => $marks,
                    'grade' => ExamResult::calculateGrade($percentage),
                ]
            );
        }

        return redirect()->route('exams.show', $exam)->with('success', 'Exam results saved successfully.');
    }
}
