<x-app-layout>
    <x-slot name="title">{{ $student->full_name }}</x-slot>
    <x-slot name="heading">{{ $student->full_name }}</x-slot>
    <x-slot name="subtitle">{{ $student->admission_no }} · {{ $student->schoolClass?->display_name ?? 'Unassigned' }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('students.edit', $student) }}" class="btn-primary">Edit</a>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="panel p-6 lg:col-span-1">
            <h2 class="font-display text-lg font-semibold">Profile</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-3"><dt class="text-ink-500">Gender</dt><dd class="font-medium capitalize">{{ $student->gender }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-ink-500">DOB</dt><dd class="font-medium">{{ $student->date_of_birth->format('M d, Y') }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-ink-500">Email</dt><dd class="font-medium">{{ $student->email ?? '—' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-ink-500">Phone</dt><dd class="font-medium">{{ $student->phone ?? '—' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-ink-500">Parent</dt><dd class="font-medium">{{ $student->parent_name ?? '—' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-ink-500">Status</dt><dd><x-status-badge :status="$student->status" /></dd></div>
            </dl>
        </section>

        <section class="panel overflow-hidden lg:col-span-2">
            <div class="border-b border-ink-100 px-5 py-4"><h2 class="font-display text-lg font-semibold">Fee history</h2></div>
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead><tr><th>Title</th><th>Amount</th><th>Paid</th><th>Status</th></tr></thead>
                    <tbody class="divide-y divide-ink-100">
                        @forelse ($student->fees as $fee)
                            <tr>
                                <td>{{ $fee->title }}</td>
                                <td>₹{{ number_format($fee->amount, 0) }}</td>
                                <td>₹{{ number_format($fee->paid_amount, 0) }}</td>
                                <td><x-status-badge :status="$fee->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-ink-500">No fees recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
