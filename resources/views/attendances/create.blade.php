<x-app-layout>
    <x-slot name="title">Mark Attendance</x-slot>
    <x-slot name="heading">Mark attendance</x-slot>
    <x-slot name="subtitle">Select a class and date, then set each student status</x-slot>

    <form method="GET" action="{{ route('attendances.create') }}" class="panel mb-5 grid gap-3 p-4 md:grid-cols-3">
        <div>
            <label class="form-label">Class</label>
            <select name="class_id" class="form-input-field" onchange="this.form.submit()">
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" @selected($classId == $class->id)>{{ $class->display_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Date</label>
            <input type="date" name="date" value="{{ $date }}" class="form-input-field" onchange="this.form.submit()">
        </div>
    </form>

    @if ($students->isEmpty())
        <div class="panel p-8 text-center text-ink-500">No active students in this class.</div>
    @else
        <form method="POST" action="{{ route('attendances.store') }}" class="panel overflow-hidden">
            @csrf
            <input type="hidden" name="school_class_id" value="{{ $classId }}">
            <input type="hidden" name="date" value="{{ $date }}">
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Admission</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-100">
                        @foreach ($students as $student)
                            <tr>
                                <td class="font-semibold">{{ $student->full_name }}</td>
                                <td>{{ $student->admission_no }}</td>
                                <td>
                                    <select name="statuses[{{ $student->id }}]" class="form-input-field max-w-xs">
                                        @foreach (['present','absent','late','excused'] as $status)
                                            <option value="{{ $status }}" @selected(($existing[$student->id] ?? 'present') === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-ink-100 px-5 py-4">
                <button class="btn-primary">Save attendance</button>
            </div>
        </form>
    @endif
</x-app-layout>
