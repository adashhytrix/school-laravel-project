<x-app-layout>
    <x-slot name="title">Add Fee</x-slot>
    <x-slot name="heading">Add fee</x-slot>
    <x-slot name="subtitle">Create a student fee invoice</x-slot>

    <form method="POST" action="{{ route('fees.store') }}" class="panel max-w-4xl p-6">
        @csrf
        @include('fees._form')
        <div class="mt-6 flex gap-3">
            <button class="btn-primary">Save fee</button>
            <a href="{{ route('fees.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</x-app-layout>
