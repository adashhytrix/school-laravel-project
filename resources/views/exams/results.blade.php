<x-app-layout>
    <x-slot name="title">Enter Results</x-slot>
    <x-slot name="heading">Enter results</x-slot>
    <x-slot name="subtitle">{{ $exam->name }} · {{ $exam->schoolClass?->display_name }}</x-slot>

    @if ($students->isEmpty())
        <div class="panel p-8 text-center text-ink-500">No active students in this class.</div>
    @else
        <form method="POST" action="{{ route('exams.results.store', $exam) }}" class="panel overflow-hidden">
            @csrf
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Admission</th>
                            <th>Marks (out of {{ $exam->total_marks }})</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-100">
                        @foreach ($students as $student)
                            <tr>
                                <td class="font-semibold">{{ $student->full_name }}</td>
                                <td>{{ $student->admission_no }}</td>
                                <td>
                                    <input type="number" step="0.01" min="0" max="{{ $exam->total_marks }}"
                                           name="marks[{{ $student->id }}]"
                                           value="{{ old('marks.'.$student->id, $existing[$student->id] ?? '') }}"
                                           class="form-input-field max-w-xs">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-ink-100 px-5 py-4 flex gap-3">
                <button class="btn-primary">Save results</button>
                <a href="{{ route('exams.show', $exam) }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    @endif
</x-app-layout>
