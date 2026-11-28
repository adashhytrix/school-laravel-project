<x-app-layout>
    <x-slot name="title">{{ $teacher->full_name }}</x-slot>
    <x-slot name="heading">{{ $teacher->full_name }}</x-slot>
    <x-slot name="subtitle">{{ $teacher->employee_id }} · {{ $teacher->subject }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('teachers.edit', $teacher) }}" class="btn-primary">Edit</a>
    </x-slot>

    <section class="panel max-w-2xl p-6">
        <dl class="grid gap-4 sm:grid-cols-2 text-sm">
            <div><dt class="text-ink-500">Email</dt><dd class="mt-1 font-semibold">{{ $teacher->email }}</dd></div>
            <div><dt class="text-ink-500">Phone</dt><dd class="mt-1 font-semibold">{{ $teacher->phone ?? '—' }}</dd></div>
            <div><dt class="text-ink-500">Qualification</dt><dd class="mt-1 font-semibold">{{ $teacher->qualification ?? '—' }}</dd></div>
            <div><dt class="text-ink-500">Class</dt><dd class="mt-1 font-semibold">{{ $teacher->schoolClass?->display_name ?? '—' }}</dd></div>
            <div><dt class="text-ink-500">Joined</dt><dd class="mt-1 font-semibold">{{ $teacher->joining_date->format('M d, Y') }}</dd></div>
            <div><dt class="text-ink-500">Salary</dt><dd class="mt-1 font-semibold">{{ $teacher->salary ? '₹'.number_format($teacher->salary, 0) : '—' }}</dd></div>
            <div><dt class="text-ink-500">Status</dt><dd class="mt-1"><x-status-badge :status="$teacher->status" /></dd></div>
            <div class="sm:col-span-2"><dt class="text-ink-500">Address</dt><dd class="mt-1 font-semibold">{{ $teacher->address ?? '—' }}</dd></div>
        </dl>
    </section>
</x-app-layout>
