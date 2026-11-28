@php $fee = $fee ?? null; @endphp
<div class="grid gap-4 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="form-label">Student</label>
        <select name="student_id" class="form-input-field" required>
            <option value="">Select student</option>
            @foreach ($students as $student)
                <option value="{{ $student->id }}" @selected(old('student_id', $fee?->student_id) == $student->id)>{{ $student->full_name }} ({{ $student->admission_no }})</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">Title</label>
        <input type="text" name="title" value="{{ old('title', $fee?->title) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Status</label>
        <select name="status" class="form-input-field" required>
            @foreach (['pending','partial','paid','overdue'] as $status)
                <option value="{{ $status }}" @selected(old('status', $fee?->status ?? 'pending') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">Amount</label>
        <input type="number" step="0.01" name="amount" value="{{ old('amount', $fee?->amount) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Paid amount</label>
        <input type="number" step="0.01" name="paid_amount" value="{{ old('paid_amount', $fee?->paid_amount ?? 0) }}" class="form-input-field">
    </div>
    <div>
        <label class="form-label">Due date</label>
        <input type="date" name="due_date" value="{{ old('due_date', optional($fee?->due_date)->format('Y-m-d') ?? now()->addDays(7)->toDateString()) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Paid date</label>
        <input type="date" name="paid_date" value="{{ old('paid_date', optional($fee?->paid_date)->format('Y-m-d')) }}" class="form-input-field">
    </div>
    <div>
        <label class="form-label">Payment method</label>
        <input type="text" name="payment_method" value="{{ old('payment_method', $fee?->payment_method) }}" class="form-input-field" placeholder="Cash, UPI, Card...">
    </div>
    <div class="md:col-span-2">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="3" class="form-input-field">{{ old('notes', $fee?->notes) }}</textarea>
    </div>
</div>
