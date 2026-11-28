<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $students = Student::with('schoolClass')
            ->when($request->search, function ($q, $search) {
                $q->where(function ($query) use ($search) {
                    $query->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('admission_no', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->class_id, fn ($q, $id) => $q->where('school_class_id', $id))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $classes = SchoolClass::orderBy('name')->get();

        return view('students.index', compact('students', 'classes'));
    }

    public function create(): View
    {
        $classes = SchoolClass::orderBy('name')->get();

        return view('students.create', compact('classes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'admission_no' => 'required|string|max:50|unique:students,admission_no',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'required|date',
            'email' => 'nullable|email|unique:students,email',
            'phone' => 'nullable|string|max:20',
            'parent_name' => 'nullable|string|max:150',
            'parent_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'school_class_id' => 'nullable|exists:school_classes,id',
            'admission_date' => 'required|date',
            'status' => 'required|in:active,inactive,graduated',
        ]);

        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    public function show(Student $student): View
    {
        $student->load(['schoolClass', 'fees', 'attendances', 'examResults.exam']);

        return view('students.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        $classes = SchoolClass::orderBy('name')->get();

        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $request->validate([
            'admission_no' => 'required|string|max:50|unique:students,admission_no,'.$student->id,
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'required|date',
            'email' => 'nullable|email|unique:students,email,'.$student->id,
            'phone' => 'nullable|string|max:20',
            'parent_name' => 'nullable|string|max:150',
            'parent_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'school_class_id' => 'nullable|exists:school_classes,id',
            'admission_date' => 'required|date',
            'status' => 'required|in:active,inactive,graduated',
        ]);

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
