<x-app-layout>
    <x-slot name="title">Exams</x-slot>
    <x-slot name="heading">Exams</x-slot>
    <x-slot name="subtitle">Schedule assessments and publish results</x-slot>
    <x-slot name="actions">
        <a href="{{ route('exams.create') }}" class="btn-primary">Create exam</a>
    </x-slot>

    <form method="GET" class="panel mb-5 grid gap-3 p-4 md:grid-cols-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search exam or subject..." class="form-input-field">
        <select name="class_id" class="form-input-field">
            <option value="">All classes</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->display_name }}</option>
            @endforeach
        </select>
        <select name="type" class="form-input-field">
            <option value="">All types</option>
            @foreach (['midterm','final','quiz','assignment'] as $type)
                <option value="{{ $type }}" @selected(request('type') === $type)>{{ ucfirst($type) }}</option>
            @endforeach
        </select>
        <button class="btn-secondary">Filter</button>
    </form>

    <div class="panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Exam</th>
                        <th>Class</th>
                        <th>Date</th>
                        <th>Marks</th>
                        <th>Type</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @forelse ($exams as $exam)
                        <tr class="hover:bg-brand-50/30">
                            <td>
                                <p class="font-semibold text-ink-900">{{ $exam->name }}</p>
                                <p class="text-xs text-ink-500">{{ $exam->subject }}</p>
                            </td>
                            <td>{{ $exam->schoolClass?->display_name }}</td>
                            <td>{{ $exam->exam_date->format('M d, Y') }}</td>
                            <td>{{ rtrim(rtrim(number_format($exam->total_marks, 2), '0'), '.') }}</td>
                            <td><x-status-badge :status="$exam->type" /></td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('exams.show', $exam) }}" class="text-sm font-semibold text-brand-700">View</a>
                                    <a href="{{ route('exams.results', $exam) }}" class="text-sm font-semibold text-amber-700">Results</a>
                                    <a href="{{ route('exams.edit', $exam) }}" class="text-sm font-semibold text-ink-600">Edit</a>
                                    <form method="POST" action="{{ route('exams.destroy', $exam) }}" onsubmit="return confirm('Delete this exam?')">
                                        @csrf @method('DELETE')
                                        <button class="text-sm font-semibold text-rose-600">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-ink-500">No exams found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-ink-100 px-4 py-3">{{ $exams->links() }}</div>
    </div>
</x-app-layout>
