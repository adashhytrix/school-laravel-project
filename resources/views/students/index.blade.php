<x-app-layout>
    <x-slot name="title">Students</x-slot>
    <x-slot name="heading">Students</x-slot>
    <x-slot name="subtitle">Manage admissions, classes, and student profiles</x-slot>
    <x-slot name="actions">
        <a href="{{ route('students.create') }}" class="btn-primary">Add student</a>
    </x-slot>

    <form method="GET" class="panel mb-5 grid gap-3 p-4 md:grid-cols-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, admission, email..." class="form-input-field md:col-span-2">
        <select name="class_id" class="form-input-field">
            <option value="">All classes</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->display_name }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <select name="status" class="form-input-field">
                <option value="">All status</option>
                @foreach (['active','inactive','graduated'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="btn-secondary">Filter</button>
        </div>
    </form>

    <div class="panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Admission</th>
                        <th>Class</th>
                        <th>Parent</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @forelse ($students as $student)
                        <tr class="hover:bg-brand-50/30">
                            <td>
                                <p class="font-semibold text-ink-900">{{ $student->full_name }}</p>
                                <p class="text-xs text-ink-500">{{ $student->email }}</p>
                            </td>
                            <td>{{ $student->admission_no }}</td>
                            <td>{{ $student->schoolClass?->display_name ?? '—' }}</td>
                            <td>{{ $student->parent_name ?? '—' }}</td>
                            <td><x-status-badge :status="$student->status" /></td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('students.show', $student) }}" class="text-sm font-semibold text-brand-700">View</a>
                                    <a href="{{ route('students.edit', $student) }}" class="text-sm font-semibold text-ink-600">Edit</a>
                                    <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Delete this student?')">
                                        @csrf @method('DELETE')
                                        <button class="text-sm font-semibold text-rose-600">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-ink-500">No students found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-ink-100 px-4 py-3">{{ $students->links() }}</div>
    </div>
</x-app-layout>
