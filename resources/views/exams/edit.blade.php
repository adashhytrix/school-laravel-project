<x-app-layout>
    <x-slot name="title">Edit Exam</x-slot>
    <x-slot name="heading">Edit exam</x-slot>
    <x-slot name="subtitle">{{ $exam->name }}</x-slot>

    <form method="POST" action="{{ route('exams.update', $exam) }}" class="panel max-w-4xl p-6">
        @csrf @method('PUT')
        @include('exams._form', ['exam' => $exam])
        <div class="mt-6 flex gap-3">
            <button class="btn-primary">Update exam</button>
            <a href="{{ route('exams.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</x-app-layout>
