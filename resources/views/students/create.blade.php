<x-app-layout>
    <x-slot name="title">Add Student</x-slot>
    <x-slot name="heading">Add student</x-slot>
    <x-slot name="subtitle">Create a new student admission record</x-slot>

    <form method="POST" action="{{ route('students.store') }}" class="panel max-w-4xl p-6">
        @csrf
        @include('students._form')
        <div class="mt-6 flex gap-3">
            <button class="btn-primary">Save student</button>
            <a href="{{ route('students.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</x-app-layout>
