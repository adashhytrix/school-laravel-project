<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->get('date', now()->toDateString());
        $classId = $request->get('class_id');

        $classes = SchoolClass::orderBy('name')->get();

        $attendances = Attendance::with(['student', 'schoolClass'])
            ->when($date, fn ($q) => $q->whereDate('date', $date))
            ->when($classId, fn ($q) => $q->where('school_class_id', $classId))
            ->latest('date')
            ->paginate(15)
            ->withQueryString();

        return view('attendances.index', compact('attendances', 'classes', 'date', 'classId'));
    }

    public function create(Request $request): View
    {
        $classes = SchoolClass::orderBy('name')->get();
        $classId = $request->get('class_id', $classes->first()?->id);
        $date = $request->get('date', now()->toDateString());

        $students = $classId
            ? Student::where('school_class_id', $classId)->where('status', 'active')->orderBy('first_name')->get()
            : collect();

        $existing = Attendance::whereDate('date', $date)
            ->whereIn('student_id', $students->pluck('id'))
            ->pluck('status', 'student_id');

        return view('attendances.create', compact('classes', 'students', 'classId', 'date', 'existing'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'date' => 'required|date',
            'statuses' => 'required|array',
            'statuses.*' => 'in:present,absent,late,excused',
        ]);

        foreach ($data['statuses'] as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $data['date'],
                ],
                [
                    'school_class_id' => $data['school_class_id'],
                    'status' => $status,
                ]
            );
        }

        return redirect()->route('attendances.index', [
            'date' => $data['date'],
            'class_id' => $data['school_class_id'],
        ])->with('success', 'Attendance saved successfully.');
    }

    public function show(Attendance $attendance): View
    {
        $attendance->load(['student', 'schoolClass']);

        return view('attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance): View
    {
        $attendance->load(['student', 'schoolClass']);

        return view('attendances.edit', compact('attendance'));
    }

    public function update(Request $request, Attendance $attendance): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:present,absent,late,excused',
            'remarks' => 'nullable|string',
        ]);

        $attendance->update($data);

        return redirect()->route('attendances.index')->with('success', 'Attendance updated successfully.');
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        $attendance->delete();

        return redirect()->route('attendances.index')->with('success', 'Attendance deleted successfully.');
    }
}
