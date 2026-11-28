@php $student = $student ?? null; @endphp
<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="form-label">Admission No</label>
        <input type="text" name="admission_no" value="{{ old('admission_no', $student?->admission_no) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Status</label>
        <select name="status" class="form-input-field" required>
            @foreach (['active','inactive','graduated'] as $status)
                <option value="{{ $status }}" @selected(old('status', $student?->status ?? 'active') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">First name</label>
        <input type="text" name="first_name" value="{{ old('first_name', $student?->first_name) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Last name</label>
        <input type="text" name="last_name" value="{{ old('last_name', $student?->last_name) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Gender</label>
        <select name="gender" class="form-input-field" required>
            @foreach (['male','female','other'] as $gender)
                <option value="{{ $gender }}" @selected(old('gender', $student?->gender) === $gender)>{{ ucfirst($gender) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">Date of birth</label>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', optional($student?->date_of_birth)->format('Y-m-d')) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email', $student?->email) }}" class="form-input-field">
    </div>
    <div>
        <label class="form-label">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $student?->phone) }}" class="form-input-field">
    </div>
    <div>
        <label class="form-label">Parent name</label>
        <input type="text" name="parent_name" value="{{ old('parent_name', $student?->parent_name) }}" class="form-input-field">
    </div>
    <div>
        <label class="form-label">Parent phone</label>
        <input type="text" name="parent_phone" value="{{ old('parent_phone', $student?->parent_phone) }}" class="form-input-field">
    </div>
    <div>
        <label class="form-label">Class</label>
        <select name="school_class_id" class="form-input-field">
            <option value="">Unassigned</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(old('school_class_id', $student?->school_class_id) == $class->id)>{{ $class->display_name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">Admission date</label>
        <input type="date" name="admission_date" value="{{ old('admission_date', optional($student?->admission_date)->format('Y-m-d') ?? now()->toDateString()) }}" class="form-input-field" required>
    </div>
    <div class="md:col-span-2">
        <label class="form-label">Address</label>
        <textarea name="address" rows="3" class="form-input-field">{{ old('address', $student?->address) }}</textarea>
    </div>
</div>
