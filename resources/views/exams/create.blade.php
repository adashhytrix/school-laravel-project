<x-app-layout>
    <x-slot name="title">Create Exam</x-slot>
    <x-slot name="heading">Create exam</x-slot>
    <x-slot name="subtitle">Schedule a new assessment</x-slot>

    <form method="POST" action="{{ route('exams.store') }}" class="panel max-w-4xl p-6">
        @csrf
        @include('exams._form')
        <div class="mt-6 flex gap-3">
            <button class="btn-primary">Save exam</button>
            <a href="{{ route('exams.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</x-app-layout>
