@php
    $paper = $paper ?? null;
    $questions = old('questions', $paper?->questions ?? [['text' => '', 'marks' => '']]);
    $durationOptions = [15, 30, 45, 60, 75, 90, 105, 120, 150, 180, 210, 240, 300, 360, 420, 480];
    if ($paper && ! in_array((int) $paper->duration_minutes, $durationOptions, true)) {
        $durationOptions[] = (int) $paper->duration_minutes;
        sort($durationOptions);
    }
    if (! is_array($questions) || $questions === []) {
        $questions = [['text' => '', 'marks' => '', 'type' => 'written', 'options' => ['', '', '', '']]];
    }
    $questions = array_map(function ($question) {
        $question = is_array($question) ? $question : [];
        $question['type'] = $question['type'] ?? 'written';
        $question['options'] = array_values(array_pad($question['options'] ?? [], 4, ''));
        $correctOptions = $question['correct_options'] ?? [];
        $question['correct_options'] = is_array($correctOptions) ? array_map('intval', $correctOptions) : [];

        return $question;
    }, $questions);
@endphp

<div class="grid gap-4 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="exam_id" class="form-label">Scheduled exam</label>
        <select id="exam_id" name="exam_id" class="form-input-field" required>
            <option value="">Select an exam</option>
            @foreach ($exams as $exam)
                <option value="{{ $exam->id }}" @selected(old('exam_id', $paper?->exam_id ?? request('exam_id')) == $exam->id)>
                    {{ $exam->name }} — {{ $exam->subject }} · {{ $exam->schoolClass?->display_name }} · {{ $exam->exam_date->format('M d, Y') }} · {{ rtrim(rtrim(number_format($exam->total_marks, 2), '0'), '.') }} marks
                </option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label for="title" class="form-label">Paper title</label>
        <input id="title" type="text" name="title" value="{{ old('title', $paper?->title) }}" class="form-input-field" required maxlength="150">
    </div>
    <div>
        <label for="duration_minutes" class="form-label">Paper duration</label>
        <select id="duration_minutes" name="duration_minutes" class="form-input-field" required>
            <option value="">Select duration</option>
            @foreach ($durationOptions as $duration)
                <option value="{{ $duration }}" @selected((string) old('duration_minutes', $paper?->duration_minutes) === (string) $duration)>{{ $duration }} minutes</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label for="instructions" class="form-label">Instructions <span class="font-normal text-ink-500">(optional)</span></label>
        <textarea id="instructions" name="instructions" rows="3" class="form-input-field">{{ old('instructions', $paper?->instructions) }}</textarea>
    </div>
</div>

<section class="mt-6" x-data="{ questions: @js($questions), totalMarks() { return this.questions.reduce((total, question) => total + (parseFloat(question.marks) || 0), 0).toFixed(2) } }">
    <div class="mb-3 flex items-center justify-between gap-3">
        <div>
            <h2 class="font-display text-lg font-semibold">Questions</h2>
            <p class="text-sm text-ink-500">Question marks must add up to the scheduled exam total.</p>
        </div>
        <button type="button" class="btn-secondary" @click="questions.push({ text: '', marks: '', type: 'written', options: ['', '', '', ''], correct_options: [] })">Add question</button>
    </div>
    <p class="mb-3 text-sm font-semibold text-ink-700">Question marks total: <span x-text="totalMarks()"></span></p>

    <div class="space-y-4">
        <template x-for="(question, index) in questions" :key="index">
            <div class="rounded-xl border border-ink-200 p-4">
                <div class="mb-3 flex items-center justify-between">
                    <p class="font-semibold text-ink-800">Question <span x-text="index + 1"></span></p>
                    <button type="button" class="text-sm font-semibold text-rose-600" @click="questions.length > 1 && questions.splice(index, 1)" :disabled="questions.length === 1">Remove</button>
                </div>
                <div class="grid gap-3 md:grid-cols-[1fr_10rem]">
                    <div>
                        <label class="form-label" :for="'question-' + index">Question text</label>
                        <textarea :id="'question-' + index" :name="'questions[' + index + '][text]'" x-model="question.text" rows="3" class="form-input-field" required maxlength="3000"></textarea>
                    </div>
                    <div>
                        <label class="form-label" :for="'type-' + index">Question type</label>
                        <select :id="'type-' + index" :name="'questions[' + index + '][type]'" x-model="question.type" class="form-input-field" required>
                            <option value="written">Manual / Written</option>
                            <option value="multiple_choice">Multiple choice</option>
                        </select>
                        <label class="form-label" :for="'marks-' + index">Marks</label>
                        <input :id="'marks-' + index" :name="'questions[' + index + '][marks]'" x-model="question.marks" type="number" step="0.01" min="0.01" max="9999" class="form-input-field" required>
                    </div>
                </div>
                <div x-show="question.type === 'multiple_choice'" class="mt-4 grid gap-3 sm:grid-cols-2">
                    <template x-for="(letter, optionIndex) in ['A', 'B', 'C', 'D']" :key="optionIndex">
                        <div>
                            <label class="form-label" :for="'option-' + index + '-' + optionIndex" x-text="'Option ' + letter"></label>
                            <div class="flex items-center gap-3">
                                <input :id="'option-' + index + '-' + optionIndex" :name="'questions[' + index + '][options][' + optionIndex + ']'" x-model="question.options[optionIndex]" :required="question.type === 'multiple_choice'" :disabled="question.type !== 'multiple_choice'" type="text" maxlength="500" class="form-input-field">
                                <label :for="'correct-' + index + '-' + optionIndex" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-medium text-ink-600">
                                    <input :id="'correct-' + index + '-' + optionIndex" :name="'questions[' + index + '][correct_options][]'" x-model="question.correct_options" :value="optionIndex" :disabled="question.type !== 'multiple_choice'" type="checkbox" class="rounded border-ink-300 text-brand-700 focus:ring-brand-600">
                                    Correct
                                </label>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </template>
    </div>
</section>
