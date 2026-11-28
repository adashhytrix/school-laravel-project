<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
    <x-slot name="heading">Campus overview</x-slot>
    <x-slot name="subtitle">Live snapshot of students, staff, fees, and exams</x-slot>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="stat-tile">
            <p class="text-sm font-medium text-ink-500">Active students</p>
            <p class="mt-2 font-display text-3xl font-semibold text-ink-900">{{ number_format($stats['students']) }}</p>
            <div class="absolute -right-4 -top-4 h-20 w-20 rounded-full bg-brand-100/80"></div>
        </div>
        <div class="stat-tile">
            <p class="text-sm font-medium text-ink-500">Active teachers</p>
            <p class="mt-2 font-display text-3xl font-semibold text-ink-900">{{ number_format($stats['teachers']) }}</p>
            <div class="absolute -right-4 -top-4 h-20 w-20 rounded-full bg-sky-100/80"></div>
        </div>
        <div class="stat-tile">
            <p class="text-sm font-medium text-ink-500">Outstanding fees</p>
            <p class="mt-2 font-display text-3xl font-semibold text-ink-900">₹{{ number_format($stats['pending_fees'], 0) }}</p>
            <div class="absolute -right-4 -top-4 h-20 w-20 rounded-full bg-amber-100/80"></div>
        </div>
        <div class="stat-tile">
            <p class="text-sm font-medium text-ink-500">Upcoming exams</p>
            <p class="mt-2 font-display text-3xl font-semibold text-ink-900">{{ number_format($stats['exams']) }}</p>
            <div class="absolute -right-4 -top-4 h-20 w-20 rounded-full bg-rose-100/70"></div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="panel xl:col-span-2 overflow-hidden">
            <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                <h2 class="font-display text-lg font-semibold text-ink-900">Recent students</h2>
                <a href="{{ route('students.index') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Admission</th>
                            <th>Class</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-100">
                        @forelse ($recentStudents as $student)
                            <tr class="hover:bg-brand-50/40">
                                <td class="font-medium text-ink-900">{{ $student->full_name }}</td>
                                <td>{{ $student->admission_no }}</td>
                                <td>{{ $student->schoolClass?->display_name ?? '—' }}</td>
                                <td><x-status-badge :status="$student->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-ink-500">No students yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel overflow-hidden">
            <div class="border-b border-ink-100 px-5 py-4">
                <h2 class="font-display text-lg font-semibold text-ink-900">Today’s attendance</h2>
            </div>
            <div class="space-y-4 p-5">
                @foreach (['present' => 'Present', 'late' => 'Late', 'absent' => 'Absent'] as $key => $label)
                    <div>
                        <div class="mb-1 flex justify-between text-sm">
                            <span class="font-medium text-ink-700">{{ $label }}</span>
                            <span class="text-ink-500">{{ $attendanceToday[$key] }}</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-ink-100">
                            @php $total = max(1, array_sum($attendanceToday)); @endphp
                            <div class="h-full rounded-full {{ $key === 'present' ? 'bg-brand-600' : ($key === 'late' ? 'bg-amber-500' : 'bg-rose-500') }}" style="width: {{ ($attendanceToday[$key] / $total) * 100 }}%"></div>
                        </div>
                    </div>
                @endforeach
                <a href="{{ route('attendances.create') }}" class="btn-primary mt-2 w-full">Mark attendance</a>
            </div>
        </section>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="panel overflow-hidden">
            <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                <h2 class="font-display text-lg font-semibold text-ink-900">Upcoming exams</h2>
                <a href="{{ route('exams.index') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">Manage</a>
            </div>
            <ul class="divide-y divide-ink-100">
                @forelse ($upcomingExams as $exam)
                    <li class="flex items-start justify-between gap-3 px-5 py-4">
                        <div>
                            <p class="font-semibold text-ink-900">{{ $exam->name }}</p>
                            <p class="text-sm text-ink-500">{{ $exam->subject }} · {{ $exam->schoolClass?->display_name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-brand-700">{{ $exam->exam_date->format('M d') }}</p>
                            <x-status-badge :status="$exam->type" class="mt-1" />
                        </div>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-ink-500">No upcoming exams.</li>
                @endforelse
            </ul>
        </section>

        <section class="panel overflow-hidden">
            <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
                <h2 class="font-display text-lg font-semibold text-ink-900">Recent fee activity</h2>
                <a href="{{ route('fees.index') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">Manage</a>
            </div>
            <ul class="divide-y divide-ink-100">
                @forelse ($recentFees as $fee)
                    <li class="flex items-start justify-between gap-3 px-5 py-4">
                        <div>
                            <p class="font-semibold text-ink-900">{{ $fee->student?->full_name }}</p>
                            <p class="text-sm text-ink-500">{{ $fee->title }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-ink-800">₹{{ number_format($fee->amount, 0) }}</p>
                            <x-status-badge :status="$fee->status" class="mt-1" />
                        </div>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-ink-500">No fee records yet.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-app-layout>
