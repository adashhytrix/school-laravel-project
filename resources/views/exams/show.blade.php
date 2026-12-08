<x-app-layout>
    <x-slot name="title">{{ $exam->name }}</x-slot>
    <x-slot name="heading">{{ $exam->name }}</x-slot>
    <x-slot name="subtitle">{{ $exam->subject }} · {{ $exam->schoolClass?->display_name }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('papers.create', ['exam_id' => $exam->id]) }}" class="btn-secondary">Create paper</a>
        <a href="{{ route('exams.results', $exam) }}" class="btn-primary">Enter results</a>
        <a href="{{ route('exams.edit', $exam) }}" class="btn-secondary">Edit</a>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="panel p-6">
            <h2 class="font-display text-lg font-semibold">Details</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-ink-500">Date</dt><dd class="font-semibold">{{ $exam->exam_date->format('M d, Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink-500">Time</dt><dd class="font-semibold">{{ $exam->start_time ? substr($exam->start_time, 0, 5) : '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink-500">Duration</dt><dd class="font-semibold">{{ $exam->duration_minutes }} min</dd></div>
                <div class="flex justify-between"><dt class="text-ink-500">Total / Pass</dt><dd class="font-semibold">{{ $exam->total_marks }} / {{ $exam->pass_marks }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink-500">Type</dt><dd><x-status-badge :status="$exam->type" /></dd></div>
            </dl>
            @if ($exam->description)
                <p class="mt-4 text-sm text-ink-600">{{ $exam->description }}</p>
            @endif
        </section>

        <section class="panel overflow-hidden lg:col-span-2">
            <div class="border-b border-ink-100 px-5 py-4">
                <h2 class="font-display text-lg font-semibold">Results</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Marks</th>
                            <th>Grade</th>
                            <th>Result</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-100">
                        @forelse ($exam->results as $result)
                            <tr>
                                <td class="font-semibold">{{ $result->student?->full_name }}</td>
                                <td>{{ $result->marks_obtained }} / {{ $exam->total_marks }}</td>
                                <td>{{ $result->grade }}</td>
                                <td>
                                    @if ($result->marks_obtained >= $exam->pass_marks)
                                        <span class="badge-success">Pass</span>
                                    @else
                                        <span class="badge-danger">Fail</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-ink-500">No results entered yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
