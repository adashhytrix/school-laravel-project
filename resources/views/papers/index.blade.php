<x-app-layout>
    <x-slot name="title">Question papers</x-slot>
    <x-slot name="heading">Question papers</x-slot>
    <x-slot name="subtitle">Create, edit, and print exam papers</x-slot>
    <x-slot name="actions">
        <a href="{{ route('papers.create') }}" class="btn-primary">Create paper</a>
    </x-slot>

    <form method="GET" class="panel mb-5 flex flex-col gap-3 p-4 sm:flex-row">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search papers, exams, or subjects..." class="form-input-field">
        <button class="btn-secondary">Search</button>
    </form>

    <div class="panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Paper</th>
                        <th>Exam</th>
                        <th>Class</th>
                        <th>Questions</th>
                        <th>Marks</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @forelse ($papers as $paper)
                        <tr class="hover:bg-brand-50/30">
                            <td>
                                <p class="font-semibold text-ink-900">{{ $paper->title }}</p>
                                <p class="text-xs text-ink-500">{{ $paper->exam?->subject }}</p>
                            </td>
                            <td>{{ $paper->exam?->name }}</td>
                            <td>{{ $paper->exam?->schoolClass?->display_name }}</td>
                            <td>{{ count($paper->questions) }}</td>
                            <td>{{ rtrim(rtrim(number_format($paper->question_total, 2), '0'), '.') }}</td>
                            <td>
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('papers.show', $paper) }}" class="text-sm font-semibold text-brand-700">View</a>
                                    <a href="{{ route('papers.print', $paper) }}" class="text-sm font-semibold text-amber-700">Print</a>
                                    <a href="{{ route('papers.edit', $paper) }}" class="text-sm font-semibold text-ink-600">Edit</a>
                                    <form method="POST" action="{{ route('papers.destroy', $paper) }}" onsubmit="return confirm('Delete this question paper?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-sm font-semibold text-rose-600">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-ink-500">No question papers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-ink-100 px-4 py-3">{{ $papers->links() }}</div>
    </div>
</x-app-layout>
