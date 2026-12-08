<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $paper->title }} — {{ config('app.name', 'SchoolHub') }}</title>
    <style>
        body { color: #172033; font: 16px/1.55 Arial, sans-serif; margin: 0; }
        .paper { margin: 32px auto; max-width: 800px; padding: 32px; }
        .controls { display: flex; gap: 12px; margin: 0 auto; max-width: 800px; padding: 20px 32px 0; }
        .controls a, .controls button { background: #173b63; border: 0; border-radius: 6px; color: white; cursor: pointer; font-size: 14px; padding: 10px 16px; text-decoration: none; }
        .school, h1, .exam-info { text-align: center; }
        .school { font-size: 14px; font-weight: bold; letter-spacing: 2px; text-transform: uppercase; }
        h1 { font-size: 25px; margin: 8px 0; }
        .exam-info { margin: 0; }
        .student-info { border-bottom: 1px solid #8792a2; border-top: 1px solid #8792a2; display: flex; justify-content: space-between; margin: 24px 0 16px; padding: 12px 0; }
        .meta { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin: 16px 0; }
        .instructions { border-top: 1px solid #8792a2; padding-top: 12px; }
        .questions { list-style: none; margin: 24px 0; padding: 0; }
        .question { break-inside: avoid; display: grid; grid-template-columns: 32px 1fr auto; gap: 10px; margin-bottom: 22px; }
        .question-content { min-width: 0; }
        .question-text { white-space: pre-line; }
        .options { align-items: center; display: flex; flex-wrap: wrap; gap: 8px 20px; margin: 8px 0 0; padding: 0; }
        .options li { align-items: center; break-inside: avoid; display: inline-flex; gap: 8px; list-style: none; }
        .option-checkbox { border: 1px solid #172033; box-sizing: border-box; display: inline-block; flex: 0 0 14px; height: 14px; width: 14px; }
        @page { margin: 18mm; size: A4; }
        @media print {
            .controls { display: none; }
            .paper { margin: 0; max-width: none; padding: 0; }
        }
        @media screen and (max-width: 600px) {
            .paper { padding: 20px; }
            .controls { padding: 16px 20px 0; }
            .meta { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="controls">
        <button type="button" onclick="window.print()">Print paper</button>
        <a href="{{ route('papers.show', $paper) }}">Back to paper</a>
    </div>
    <main class="paper">
        <header>
            <div class="school">SchoolHub</div>
            <h1>{{ $paper->title }}</h1>
            <p class="exam-info">{{ $paper->exam?->name }} · {{ $paper->exam?->subject }} · {{ $paper->exam?->schoolClass?->display_name }}</p>
        </header>
        <div class="student-info">
            <span>Student name: ____________________</span>
            <span>Roll no.: ______________</span>
        </div>
        <div class="meta">
            <div><strong>Date:</strong> {{ $paper->exam?->exam_date?->format('M d, Y') }}</div>
            <div><strong>Duration:</strong> {{ $paper->duration_minutes }} minutes</div>
            <div><strong>Total marks:</strong> {{ rtrim(rtrim(number_format($paper->question_total, 2), '0'), '.') }}</div>
        </div>
        @if ($paper->instructions)
            <section class="instructions">
                <strong>Instructions</strong>
                <p style="white-space: pre-line;">{{ $paper->instructions }}</p>
            </section>
        @endif
        <ol class="questions">
            @foreach ($paper->questions as $question)
                <li class="question">
                    <span><strong>{{ $loop->iteration }}.</strong></span>
                    <div class="question-content">
                        <div class="question-text">{{ $question['text'] }}</div>
                        @if (($question['type'] ?? 'written') === 'multiple_choice')
                            <ul class="options">
                                @foreach ($question['options'] ?? [] as $option)
                                    <li>
                                        <strong>{{ chr(65 + $loop->index) }}.</strong>
                                        
                                        {{ $option }}
                                        <span class="option-checkbox" aria-hidden="true"></span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <strong style="white-space: nowrap;">[{{ rtrim(rtrim(number_format($question['marks'], 2), '0'), '.') }} marks]</strong>
                </li>
            @endforeach
        </ol>
    </main>
</body>
</html>
