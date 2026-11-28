<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        $stats = [
            'students' => Student::where('status', 'active')->count(),
            'teachers' => Teacher::where('status', 'active')->count(),
            'pending_fees' => Fee::whereIn('status', ['pending', 'partial', 'overdue'])->sum('amount')
                - Fee::whereIn('status', ['pending', 'partial', 'overdue'])->sum('paid_amount'),
            'exams' => Exam::where('exam_date', '>=', $today)->count(),
        ];

        $recentStudents = Student::with('schoolClass')->latest()->take(5)->get();
        $upcomingExams = Exam::with('schoolClass')->where('exam_date', '>=', $today)->orderBy('exam_date')->take(5)->get();
        $recentFees = Fee::with('student')->latest()->take(5)->get();

        $attendanceToday = [
            'present' => Attendance::whereDate('date', $today)->where('status', 'present')->count(),
            'absent' => Attendance::whereDate('date', $today)->where('status', 'absent')->count(),
            'late' => Attendance::whereDate('date', $today)->where('status', 'late')->count(),
        ];

        return view('dashboard', compact('stats', 'recentStudents', 'upcomingExams', 'recentFees', 'attendanceToday'));
    }
}
