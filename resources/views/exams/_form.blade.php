@php $exam = $exam ?? null; @endphp
<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="form-label">Exam name</label>
        <input type="text" name="name" value="{{ old('name', $exam?->name) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Subject</label>
        <input type="text" name="subject" value="{{ old('subject', $exam?->subject) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Class</label>
        <select name="school_class_id" class="form-input-field" required>
            <option value="">Select class</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(old('school_class_id', $exam?->school_class_id) == $class->id)>{{ $class->display_name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">Type</label>
        <select name="type" class="form-input-field" required>
            @foreach (['midterm','final','quiz','assignment'] as $type)
                <option value="{{ $type }}" @selected(old('type', $exam?->type ?? 'midterm') === $type)>{{ ucfirst($type) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">Exam date</label>
        <input type="date" name="exam_date" value="{{ old('exam_date', optional($exam?->exam_date)->format('Y-m-d') ?? now()->addDays(7)->toDateString()) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Start time</label>
        <input type="time" name="start_time" value="{{ old('start_time', $exam?->start_time ? \Illuminate\Support\Str::of($exam->start_time)->substr(0,5) : '10:00') }}" class="form-input-field">
    </div>
    <div>
        <label class="form-label">Duration (minutes)</label>
        <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $exam?->duration_minutes ?? 60) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Total marks</label>
        <input type="number" step="0.01" name="total_marks" value="{{ old('total_marks', $exam?->total_marks ?? 100) }}" class="form-input-field" required>
    </div>
    <div>
        <label class="form-label">Pass marks</label>
        <input type="number" step="0.01" name="pass_marks" value="{{ old('pass_marks', $exam?->pass_marks ?? 35) }}" class="form-input-field" required>
    </div>
    <div class="md:col-span-2">
        <label class="form-label">Description</label>
        <textarea name="description" rows="3" class="form-input-field">{{ old('description', $exam?->description) }}</textarea>
    </div>
</div>
