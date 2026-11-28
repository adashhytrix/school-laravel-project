<x-app-layout>
    <x-slot name="title">Edit Fee</x-slot>
    <x-slot name="heading">Edit fee</x-slot>
    <x-slot name="subtitle">{{ $fee->title }}</x-slot>

    <form method="POST" action="{{ route('fees.update', $fee) }}" class="panel max-w-4xl p-6">
        @csrf @method('PUT')
        @include('fees._form', ['fee' => $fee])
        <div class="mt-6 flex gap-3">
            <button class="btn-primary">Update fee</button>
            <a href="{{ route('fees.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</x-app-layout>
