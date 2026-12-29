<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tiketi</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('tickets.create') }}" class="inline-block px-4 py-2 bg-gray-800 text-white text-sm rounded-md">Prijavi kvar</a>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Naslov</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategorija</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($tiketi as $tiket)
                            <tr>
                                <td class="px-4 py-3">{{ $tiket->id }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('tickets.show', $tiket) }}" class="text-indigo-600 underline">{{ $tiket->title }}</a>
                                </td>
                                <td class="px-4 py-3">{{ $tiket->category->name }}</td>
                                <td class="px-4 py-3">{{ $tiket->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">Nema tiketa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>