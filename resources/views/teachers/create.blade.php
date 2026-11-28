<x-app-layout>
    <x-slot name="title">Add Teacher</x-slot>
    <x-slot name="heading">Add teacher</x-slot>
    <x-slot name="subtitle">Register a new faculty member</x-slot>

    <form method="POST" action="{{ route('teachers.store') }}" class="panel max-w-4xl p-6">
        @csrf
        @include('teachers._form')
        <div class="mt-6 flex gap-3">
            <button class="btn-primary">Save teacher</button>
            <a href="{{ route('teachers.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</x-app-layout>
