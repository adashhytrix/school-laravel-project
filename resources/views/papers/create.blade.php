<x-app-layout>
    <x-slot name="title">Create question paper</x-slot>
    <x-slot name="heading">Create question paper</x-slot>
    <x-slot name="subtitle">Build a printable paper for a scheduled exam</x-slot>

    <form method="POST" action="{{ route('papers.store') }}" class="panel max-w-4xl p-6">
        @csrf
        @include('papers._form')
        <div class="mt-6 flex gap-3">
            <button class="btn-primary">Save paper</button>
            <a href="{{ route('papers.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</x-app-layout>
