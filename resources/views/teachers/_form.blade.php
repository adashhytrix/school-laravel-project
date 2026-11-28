@php $teacher = $teacher ?? null; @endphp
<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="form-label">Employee ID</label>
        <input type="text" name="employee_id" value="{{ old('employee_id', $teacher?->employee_id) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Status</label>
        <select name="status" class="form-input-field" required>
            @foreach (['active','inactive'] as $status)
                <option value="{{ $status }}" @selected(old('status', $teacher?->status ?? 'active') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">First name</label>
        <input type="text" name="first_name" value="{{ old('first_name', $teacher?->first_name) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Last name</label>
        <input type="text" name="last_name" value="{{ old('last_name', $teacher?->last_name) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Gender</label>
        <select name="gender" class="form-input-field" required>
            @foreach (['male','female','other'] as $gender)
                <option value="{{ $gender }}" @selected(old('gender', $teacher?->gender) === $gender)>{{ ucfirst($gender) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">Subject</label>
        <input type="text" name="subject" value="{{ old('subject', $teacher?->subject) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email', $teacher?->email) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $teacher?->phone) }}" class="form-input-field">
    </div>
    <div>
        <label class="form-label">Qualification</label>
        <input type="text" name="qualification" value="{{ old('qualification', $teacher?->qualification) }}" class="form-input-field">
    </div>
    <div>
        <label class="form-label">Joining date</label>
        <input type="date" name="joining_date" value="{{ old('joining_date', optional($teacher?->joining_date)->format('Y-m-d') ?? now()->toDateString()) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Salary</label>
        <input type="number" step="0.01" name="salary" value="{{ old('salary', $teacher?->salary) }}" class="form-input-field">
    </div>
    <div>
        <label class="form-label">Assigned class</label>
        <select name="school_class_id" class="form-input-field">
            <option value="">Unassigned</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(old('school_class_id', $teacher?->school_class_id) == $class->id)>{{ $class->display_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="form-label">Address</label>
        <textarea name="address" rows="3" class="form-input-field">{{ old('address', $teacher?->address) }}</textarea>
    </div>
</div>
