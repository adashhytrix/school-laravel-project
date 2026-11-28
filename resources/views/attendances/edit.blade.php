<x-app-layout>
    <x-slot name="title">Edit Attendance</x-slot>
    <x-slot name="heading">Edit attendance</x-slot>
    <x-slot name="subtitle">{{ $attendance->student?->full_name }} · {{ $attendance->date->format('M d, Y') }}</x-slot>

    <form method="POST" action="{{ route('attendances.update', $attendance) }}" class="panel max-w-lg p-6">
        @csrf @method('PUT')
        <div class="space-y-4">
            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-input-field" required>
                    @foreach (['present','absent','late','excused'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $attendance->status) === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Remarks</label>
                <textarea name="remarks" rows="3" class="form-input-field">{{ old('remarks', $attendance->remarks) }}</textarea>
            </div>
        </div>
        <div class="mt-6 flex gap-3">
            <button class="btn-primary">Update</button>
            <a href="{{ route('attendances.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</x-app-layout>
