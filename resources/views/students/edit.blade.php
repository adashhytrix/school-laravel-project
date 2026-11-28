<x-app-layout>
    <x-slot name="title">Edit Student</x-slot>
    <x-slot name="heading">Edit student</x-slot>
    <x-slot name="subtitle">{{ $student->full_name }}</x-slot>

    <form method="POST" action="{{ route('students.update', $student) }}" class="panel max-w-4xl p-6">
        @csrf @method('PUT')
        @include('students._form', ['student' => $student])
        <div class="mt-6 flex gap-3">
            <button class="btn-primary">Update student</button>
            <a href="{{ route('students.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</x-app-layout>
