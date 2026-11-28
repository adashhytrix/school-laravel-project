<x-app-layout>
    <x-slot name="title">Attendance</x-slot>
    <x-slot name="heading">Attendance</x-slot>
    <x-slot name="subtitle">Daily classroom presence tracking</x-slot>
    <x-slot name="actions">
        <a href="{{ route('attendances.create') }}" class="btn-primary">Mark attendance</a>
    </x-slot>

    <form method="GET" class="panel mb-5 grid gap-3 p-4 md:grid-cols-4">
        <input type="date" name="date" value="{{ $date }}" class="form-input-field">
        <select name="class_id" class="form-input-field">
            <option value="">All classes</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected($classId == $class->id)>{{ $class->display_name }}</option>
            @endforeach
        </select>
        <button class="btn-secondary">Filter</button>
    </form>

    <div class="panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Class</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @forelse ($attendances as $attendance)
                        <tr class="hover:bg-brand-50/30">
                            <td>{{ $attendance->date->format('M d, Y') }}</td>
                            <td class="font-semibold">{{ $attendance->student?->full_name }}</td>
                            <td>{{ $attendance->schoolClass?->display_name }}</td>
                            <td><x-status-badge :status="$attendance->status" /></td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('attendances.edit', $attendance) }}" class="text-sm font-semibold text-ink-600">Edit</a>
                                    <form method="POST" action="{{ route('attendances.destroy', $attendance) }}" onsubmit="return confirm('Delete this record?')">
                                        @csrf @method('DELETE')
                                        <button class="text-sm font-semibold text-rose-600">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-ink-500">No attendance records for this filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-ink-100 px-4 py-3">{{ $attendances->links() }}</div>
    </div>
</x-app-layout>
