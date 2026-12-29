<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tiket #{{ $ticket->id }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                <h3 class="text-lg font-semibold">{{ $ticket->title }}</h3>
                <p><span class="font-medium">Status:</span> {{ $ticket->status }}</p>
                <p><span class="font-medium">Kategorija:</span> {{ $ticket->category->name }}</p>
                <p class="whitespace-pre-line">{{ $ticket->description }}</p>
                <a href="{{ route('tickets.index') }}" class="text-sm text-gray-600 underline">Nazad na listu</a>
            </div>
        </div>
    </div>
</x-app-layout>