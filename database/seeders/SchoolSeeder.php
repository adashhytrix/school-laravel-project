<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Fee;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@school.test'],
            [
                'name' => 'School Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $classes = collect([
            ['name' => 'Grade 8', 'section' => 'A', 'capacity' => 35, 'room' => 'R-101'],
            ['name' => 'Grade 8', 'section' => 'B', 'capacity' => 35, 'room' => 'R-102'],
            ['name' => 'Grade 9', 'section' => 'A', 'capacity' => 40, 'room' => 'R-201'],
            ['name' => 'Grade 10', 'section' => 'A', 'capacity' => 40, 'room' => 'R-301'],
        ])->map(fn ($data) => SchoolClass::create($data));

        $teachers = [
            ['employee_id' => 'T-1001', 'first_name' => 'Aisha', 'last_name' => 'Khan', 'gender' => 'female', 'email' => 'aisha@school.test', 'phone' => '9876500001', 'subject' => 'Mathematics', 'qualification' => 'M.Sc Mathematics', 'joining_date' => '2022-06-01', 'salary' => 45000, 'school_class_id' => $classes[0]->id],
            ['employee_id' => 'T-1002', 'first_name' => 'Rahul', 'last_name' => 'Mehta', 'gender' => 'male', 'email' => 'rahul@school.test', 'phone' => '9876500002', 'subject' => 'Science', 'qualification' => 'M.Sc Physics', 'joining_date' => '2021-04-15', 'salary' => 48000, 'school_class_id' => $classes[2]->id],
            ['employee_id' => 'T-1003', 'first_name' => 'Sara', 'last_name' => 'Patel', 'gender' => 'female', 'email' => 'sara@school.test', 'phone' => '9876500003', 'subject' => 'English', 'qualification' => 'M.A English', 'joining_date' => '2023-01-10', 'salary' => 42000, 'school_class_id' => $classes[3]->id],
        ];

        foreach ($teachers as $teacher) {
            Teacher::create([...$teacher, 'status' => 'active', 'address' => 'Campus Staff Quarters']);
        }

        $studentData = [
            ['admission_no' => 'STU-2024-001', 'first_name' => 'Arjun', 'last_name' => 'Sharma', 'gender' => 'male', 'school_class_id' => $classes[0]->id],
            ['admission_no' => 'STU-2024-002', 'first_name' => 'Priya', 'last_name' => 'Nair', 'gender' => 'female', 'school_class_id' => $classes[0]->id],
            ['admission_no' => 'STU-2024-003', 'first_name' => 'Kabir', 'last_name' => 'Singh', 'gender' => 'male', 'school_class_id' => $classes[1]->id],
            ['admission_no' => 'STU-2024-004', 'first_name' => 'Ananya', 'last_name' => 'Das', 'gender' => 'female', 'school_class_id' => $classes[2]->id],
            ['admission_no' => 'STU-2024-005', 'first_name' => 'Vivaan', 'last_name' => 'Joshi', 'gender' => 'male', 'school_class_id' => $classes[3]->id],
            ['admission_no' => 'STU-2024-006', 'first_name' => 'Meera', 'last_name' => 'Iyer', 'gender' => 'female', 'school_class_id' => $classes[3]->id],
        ];

        $students = collect($studentData)->map(function ($data, $index) {
            return Student::create([
                ...$data,
                'date_of_birth' => now()->subYears(13 + $index)->subDays($index * 20)->toDateString(),
                'email' => strtolower($data['first_name']).'@student.test',
                'phone' => '90000000'.(10 + $index),
                'parent_name' => 'Parent of '.$data['first_name'],
                'parent_phone' => '91000000'.(10 + $index),
                'address' => 'City Residence, Block '.($index + 1),
                'admission_date' => '2024-04-01',
                'status' => 'active',
            ]);
        });

        foreach ($students as $i => $student) {
            Fee::create([
                'student_id' => $student->id,
                'title' => 'Tuition Fee - Term 1',
                'amount' => 15000,
                'paid_amount' => $i % 3 === 0 ? 15000 : ($i % 2 === 0 ? 7500 : 0),
                'due_date' => now()->addDays(10)->toDateString(),
                'paid_date' => $i % 3 === 0 ? now()->subDays(2)->toDateString() : null,
                'status' => $i % 3 === 0 ? 'paid' : ($i % 2 === 0 ? 'partial' : 'pending'),
                'payment_method' => $i % 3 === 0 ? 'UPI' : null,
            ]);
        }

        foreach ($students->take(4) as $student) {
            Attendance::create([
                'student_id' => $student->id,
                'school_class_id' => $student->school_class_id,
                'date' => now()->toDateString(),
                'status' => collect(['present', 'present', 'late', 'absent'])->random(),
            ]);
        }

        $exam = Exam::create([
            'name' => 'Midterm Assessment',
            'subject' => 'Mathematics',
            'school_class_id' => $classes[0]->id,
            'exam_date' => now()->addDays(7)->toDateString(),
            'start_time' => '10:00',
            'duration_minutes' => 90,
            'total_marks' => 100,
            'pass_marks' => 35,
            'type' => 'midterm',
            'description' => 'Covers algebra and geometry units.',
        ]);

        Exam::create([
            'name' => 'Science Quiz',
            'subject' => 'Science',
            'school_class_id' => $classes[2]->id,
            'exam_date' => now()->addDays(3)->toDateString(),
            'start_time' => '11:30',
            'duration_minutes' => 45,
            'total_marks' => 50,
            'pass_marks' => 20,
            'type' => 'quiz',
        ]);

        foreach ($students->where('school_class_id', $classes[0]->id) as $student) {
            $marks = rand(55, 95);
            ExamResult::create([
                'exam_id' => $exam->id,
                'student_id' => $student->id,
                'marks_obtained' => $marks,
                'grade' => ExamResult::calculateGrade($marks),
            ]);
        }
    }
}
