<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Korisnici</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if (session('greska'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">{{ session('greska') }}</div>
            @endif

            <div class="mb-4">
                <a href="{{ route('users.create') }}" class="inline-block px-4 py-2 bg-gray-800 text-white text-sm rounded-md">Novi korisnik</a>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ime</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">E-pošta</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Uloga</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($korisnici as $korisnik)
                            <tr>
                                <td class="px-4 py-3">{{ $korisnik->name }}</td>
                                <td class="px-4 py-3">{{ $korisnik->email }}</td>
                                <td class="px-4 py-3">{{ $korisnik->role }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('users.edit', $korisnik) }}" class="text-indigo-600 underline">Izmeni</a>
                                    <form method="POST" action="{{ route('users.destroy', $korisnik) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 underline ml-2">Obriši</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>