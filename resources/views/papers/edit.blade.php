<x-app-layout>
    <x-slot name="title">Edit question paper</x-slot>
    <x-slot name="heading">Edit question paper</x-slot>
    <x-slot name="subtitle">{{ $paper->title }}</x-slot>

    <form method="POST" action="{{ route('papers.update', $paper) }}" class="panel max-w-4xl p-6">
        @csrf
        @method('PUT')
        @include('papers._form', ['paper' => $paper])
        <div class="mt-6 flex gap-3">
            <button class="btn-primary">Update paper</button>
            <a href="{{ route('papers.show', $paper) }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</x-app-layout>
