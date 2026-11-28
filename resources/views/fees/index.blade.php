<x-app-layout>
    <x-slot name="title">Fees</x-slot>
    <x-slot name="heading">Fees</x-slot>
    <x-slot name="subtitle">Track collections, dues, and payment status</x-slot>
    <x-slot name="actions">
        <a href="{{ route('fees.create') }}" class="btn-primary">Add fee</a>
    </x-slot>

    <div class="mb-5 grid gap-4 sm:grid-cols-3">
        <div class="stat-tile"><p class="text-sm text-ink-500">Total billed</p><p class="mt-2 font-display text-2xl font-semibold">₹{{ number_format($summary['total'], 0) }}</p></div>
        <div class="stat-tile"><p class="text-sm text-ink-500">Collected</p><p class="mt-2 font-display text-2xl font-semibold">₹{{ number_format($summary['collected'], 0) }}</p></div>
        <div class="stat-tile"><p class="text-sm text-ink-500">Open invoices</p><p class="mt-2 font-display text-2xl font-semibold">{{ $summary['pending'] }}</p></div>
    </div>

    <form method="GET" class="panel mb-5 grid gap-3 p-4 md:grid-cols-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search student or title..." class="form-input-field md:col-span-2">
        <select name="status" class="form-input-field">
            <option value="">All status</option>
            @foreach (['pending','partial','paid','overdue'] as $status)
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
                        <th>Student</th>
                        <th>Title</th>
                        <th>Amount</th>
                        <th>Paid</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @forelse ($fees as $fee)
                        <tr class="hover:bg-brand-50/30">
                            <td class="font-semibold text-ink-900">{{ $fee->student?->full_name }}</td>
                            <td>{{ $fee->title }}</td>
                            <td>₹{{ number_format($fee->amount, 0) }}</td>
                            <td>₹{{ number_format($fee->paid_amount, 0) }}</td>
                            <td>{{ $fee->due_date->format('M d, Y') }}</td>
                            <td><x-status-badge :status="$fee->status" /></td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('fees.show', $fee) }}" class="text-sm font-semibold text-brand-700">View</a>
                                    <a href="{{ route('fees.edit', $fee) }}" class="text-sm font-semibold text-ink-600">Edit</a>
                                    <form method="POST" action="{{ route('fees.destroy', $fee) }}" onsubmit="return confirm('Delete this fee record?')">
                                        @csrf @method('DELETE')
                                        <button class="text-sm font-semibold text-rose-600">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-10 text-center text-ink-500">No fee records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-ink-100 px-4 py-3">{{ $fees->links() }}</div>
    </div>
</x-app-layout>
