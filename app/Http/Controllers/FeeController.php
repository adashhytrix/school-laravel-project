<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeController extends Controller
{
    public function index(Request $request): View
    {
        $fees = Fee::with('student')
            ->when($request->search, function ($q, $search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($query) use ($search) {
                        $query->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('admission_no', 'like', "%{$search}%");
                    });
            })
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'total' => Fee::sum('amount'),
            'collected' => Fee::sum('paid_amount'),
            'pending' => Fee::whereIn('status', ['pending', 'partial', 'overdue'])->count(),
        ];

        return view('fees.index', compact('fees', 'summary'));
    }

    public function create(): View
    {
        $students = Student::where('status', 'active')->orderBy('first_name')->get();

        return view('fees.create', compact('students'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'title' => 'required|string|max:150',
            'amount' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'due_date' => 'required|date',
            'paid_date' => 'nullable|date',
            'status' => 'required|in:pending,partial,paid,overdue',
            'payment_method' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $data['paid_amount'] = $data['paid_amount'] ?? 0;
        $data['status'] = $this->resolveStatus($data['amount'], $data['paid_amount'], $data['status'], $data['due_date']);

        Fee::create($data);

        return redirect()->route('fees.index')->with('success', 'Fee record created successfully.');
    }

    public function show(Fee $fee): View
    {
        $fee->load('student.schoolClass');

        return view('fees.show', compact('fee'));
    }

    public function edit(Fee $fee): View
    {
        $students = Student::where('status', 'active')->orderBy('first_name')->get();

        return view('fees.edit', compact('fee', 'students'));
    }

    public function update(Request $request, Fee $fee): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'title' => 'required|string|max:150',
            'amount' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'due_date' => 'required|date',
            'paid_date' => 'nullable|date',
            'status' => 'required|in:pending,partial,paid,overdue',
            'payment_method' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $data['paid_amount'] = $data['paid_amount'] ?? 0;
        $data['status'] = $this->resolveStatus($data['amount'], $data['paid_amount'], $data['status'], $data['due_date']);

        $fee->update($data);

        return redirect()->route('fees.index')->with('success', 'Fee record updated successfully.');
    }

    public function destroy(Fee $fee): RedirectResponse
    {
        $fee->delete();

        return redirect()->route('fees.index')->with('success', 'Fee record deleted successfully.');
    }

    private function resolveStatus(float|string $amount, float|string $paid, string $status, string $dueDate): string
    {
        if ((float) $paid >= (float) $amount && (float) $amount > 0) {
            return 'paid';
        }

        if ((float) $paid > 0 && (float) $paid < (float) $amount) {
            return 'partial';
        }

        if ($status === 'overdue' || (now()->toDateString() > $dueDate && (float) $paid < (float) $amount)) {
            return 'overdue';
        }

        return 'pending';
    }
}
