<x-app-layout>
    <x-slot name="title">Fee Details</x-slot>
    <x-slot name="heading">{{ $fee->title }}</x-slot>
    <x-slot name="subtitle">{{ $fee->student?->full_name }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('fees.edit', $fee) }}" class="btn-primary">Edit</a>
    </x-slot>

    <section class="panel max-w-2xl p-6">
        <dl class="grid gap-4 sm:grid-cols-2 text-sm">
            <div><dt class="text-ink-500">Student</dt><dd class="mt-1 font-semibold">{{ $fee->student?->full_name }}</dd></div>
            <div><dt class="text-ink-500">Class</dt><dd class="mt-1 font-semibold">{{ $fee->student?->schoolClass?->display_name ?? '—' }}</dd></div>
            <div><dt class="text-ink-500">Amount</dt><dd class="mt-1 font-semibold">₹{{ number_format($fee->amount, 2) }}</dd></div>
            <div><dt class="text-ink-500">Paid</dt><dd class="mt-1 font-semibold">₹{{ number_format($fee->paid_amount, 2) }}</dd></div>
            <div><dt class="text-ink-500">Balance</dt><dd class="mt-1 font-semibold">₹{{ number_format($fee->balance, 2) }}</dd></div>
            <div><dt class="text-ink-500">Status</dt><dd class="mt-1"><x-status-badge :status="$fee->status" /></dd></div>
            <div><dt class="text-ink-500">Due date</dt><dd class="mt-1 font-semibold">{{ $fee->due_date->format('M d, Y') }}</dd></div>
            <div><dt class="text-ink-500">Paid date</dt><dd class="mt-1 font-semibold">{{ $fee->paid_date?->format('M d, Y') ?? '—' }}</dd></div>
            <div><dt class="text-ink-500">Method</dt><dd class="mt-1 font-semibold">{{ $fee->payment_method ?? '—' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-ink-500">Notes</dt><dd class="mt-1 font-semibold">{{ $fee->notes ?? '—' }}</dd></div>
        </dl>
    </section>
</x-app-layout>
