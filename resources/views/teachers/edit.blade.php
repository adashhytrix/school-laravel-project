<x-app-layout>
    <x-slot name="title">Edit Teacher</x-slot>
    <x-slot name="heading">Edit teacher</x-slot>
    <x-slot name="subtitle">{{ $teacher->full_name }}</x-slot>

    <form method="POST" action="{{ route('teachers.update', $teacher) }}" class="panel max-w-4xl p-6">
        @csrf @method('PUT')
        @include('teachers._form', ['teacher' => $teacher])
        <div class="mt-6 flex gap-3">
            <button class="btn-primary">Update teacher</button>
            <a href="{{ route('teachers.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</x-app-layout>
