<x-app-layout>
    <x-slot name="title">Teachers</x-slot>
    <x-slot name="heading">Teachers</x-slot>
    <x-slot name="subtitle">Faculty directory and class assignments</x-slot>
    <x-slot name="actions">
        <a href="{{ route('teachers.create') }}" class="btn-primary">Add teacher</a>
    </x-slot>

    <form method="GET" class="panel mb-5 grid gap-3 p-4 md:grid-cols-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, subject, email..." class="form-input-field md:col-span-2">
        <select name="status" class="form-input-field">
            <option value="">All status</option>
            @foreach (['active','inactive'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <button class="btn-secondary">Filter</button>
    </form>

    <div class="panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Teacher</th>
                        <th>Employee ID</th>
                        <th>Subject</th>
                        <th>Class</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @forelse ($teachers as $teacher)
                        <tr class="hover:bg-brand-50/30">
                            <td>
                                <p class="font-semibold text-ink-900">{{ $teacher->full_name }}</p>
                                <p class="text-xs text-ink-500">{{ $teacher->email }}</p>
                            </td>
                            <td>{{ $teacher->employee_id }}</td>
                            <td>{{ $teacher->subject }}</td>
                            <td>{{ $teacher->schoolClass?->display_name ?? '—' }}</td>
                            <td><x-status-badge :status="$teacher->status" /></td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('teachers.show', $teacher) }}" class="text-sm font-semibold text-brand-700">View</a>
                                    <a href="{{ route('teachers.edit', $teacher) }}" class="text-sm font-semibold text-ink-600">Edit</a>
                                    <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" onsubmit="return confirm('Delete this teacher?')">
                                        @csrf @method('DELETE')
                                        <button class="text-sm font-semibold text-rose-600">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-ink-500">No teachers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-ink-100 px-4 py-3">{{ $teachers->links() }}</div>
    </div>
</x-app-layout>
