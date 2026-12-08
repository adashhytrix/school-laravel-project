<x-app-layout>
    <x-slot name="title">{{ $paper->title }}</x-slot>
    <x-slot name="heading">{{ $paper->title }}</x-slot>
    <x-slot name="subtitle">{{ $paper->exam?->name }} · {{ $paper->exam?->subject }} · {{ $paper->exam?->schoolClass?->display_name }}</x-slot>
    <x-slot name="actions">
        <a href="{{ route('papers.print', $paper) }}" class="btn-primary">Print paper</a>
        <a href="{{ route('papers.edit', $paper) }}" class="btn-secondary">Edit</a>
    </x-slot>

    <section class="panel mx-auto max-w-4xl p-6 sm:p-10">
        <div class="border-b border-ink-200 pb-5 text-center">
            <p class="text-sm font-semibold uppercase tracking-widest text-brand-700">SchoolHub</p>
            <h2 class="mt-2 font-display text-2xl font-semibold">{{ $paper->title }}</h2>
            <p class="mt-2 text-sm text-ink-600">{{ $paper->exam?->subject }} · {{ $paper->exam?->schoolClass?->display_name }}</p>
        </div>
        <dl class="grid gap-3 border-b border-ink-200 py-4 text-sm sm:grid-cols-3">
            <div><dt class="text-ink-500">Date</dt><dd class="font-semibold">{{ $paper->exam?->exam_date?->format('M d, Y') }}</dd></div>
            <div><dt class="text-ink-500">Duration</dt><dd class="font-semibold">{{ $paper->duration_minutes }} minutes</dd></div>
            <div><dt class="text-ink-500">Paper marks</dt><dd class="font-semibold">{{ rtrim(rtrim(number_format($paper->question_total, 2), '0'), '.') }}</dd></div>
        </dl>
        @if ($paper->instructions)
            <div class="border-b border-ink-200 py-4">
                <h3 class="font-semibold">Instructions</h3>
                <p class="mt-2 whitespace-pre-line text-sm text-ink-700">{{ $paper->instructions }}</p>
            </div>
        @endif
        <ol class="mt-5 space-y-5">
            @foreach ($paper->questions as $question)
                <li class="grid grid-cols-[2rem_1fr_auto] gap-3 text-ink-900">
                    <span class="font-semibold">{{ $loop->iteration }}.</span>
                    <div>
                        <p class="whitespace-pre-line">{{ $question['text'] }}</p>
                        @if (($question['type'] ?? 'written') === 'multiple_choice')
                            <ul class="mt-2 flex flex-wrap items-center gap-x-6 gap-y-2 pl-2">
                                @foreach ($question['options'] ?? [] as $option)
                                    <li class="inline-flex items-center gap-2">
                                        <span class="shrink-0 font-semibold">{{ chr(65 + $loop->index) }}.</span>
                                        <span aria-hidden="true" class="inline-block h-4 w-4 shrink-0 border border-ink-500"></span>
                                        {{ $option }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <span class="whitespace-nowrap text-sm font-semibold">[{{ rtrim(rtrim(number_format($question['marks'], 2), '0'), '.') }} marks]</span>
                </li>
            @endforeach
        </ol>
    </section>
</x-app-layout>
