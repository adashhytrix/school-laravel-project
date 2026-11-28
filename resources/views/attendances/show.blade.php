<x-app-layout>
    <x-slot name="title">Attendance</x-slot>
    <x-slot name="heading">Attendance detail</x-slot>
    <x-slot name="actions">
        <a href="{{ route('attendances.edit', $attendance) }}" class="btn-primary">Edit</a>
    </x-slot>

    <section class="panel max-w-lg p-6 text-sm">
        <dl class="space-y-3">
            <div class="flex justify-between"><dt class="text-ink-500">Student</dt><dd class="font-semibold">{{ $attendance->student?->full_name }}</dd></div>
            <div class="flex justify-between"><dt class="text-ink-500">Class</dt><dd class="font-semibold">{{ $attendance->schoolClass?->display_name }}</dd></div>
            <div class="flex justify-between"><dt class="text-ink-500">Date</dt><dd class="font-semibold">{{ $attendance->date->format('M d, Y') }}</dd></div>
            <div class="flex justify-between"><dt class="text-ink-500">Status</dt><dd><x-status-badge :status="$attendance->status" /></dd></div>
            <div class="flex justify-between gap-4"><dt class="text-ink-500">Remarks</dt><dd class="font-semibold text-right">{{ $attendance->remarks ?? '—' }}</dd></div>
        </dl>
    </section>
</x-app-layout>
