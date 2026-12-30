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
                @php $korisnik = auth()->user(); @endphp

                @if ($korisnik->role === 'admin' && $ticket->status === 'new')
                    <form method="POST" action="{{ route('tickets.dodeli', $ticket) }}" class="flex items-center gap-2">
                        @csrf
                        <select name="technician_id" class="border-gray-300 rounded-md shadow-sm" required>
                            <option value="">Izaberi tehničara</option>
                            @foreach ($tehnicari as $tehnicar)
                                <option value="{{ $tehnicar->id }}">{{ $tehnicar->name }}</option>
                            @endforeach
                        </select>
                        <x-primary-button>Dodeli</x-primary-button>
                    </form>
                @endif

                @if ($korisnik->id === $ticket->technician_id && $ticket->status === 'assigned')
                    <form method="POST" action="{{ route('tickets.zapocni', $ticket) }}">
                        @csrf
                        <x-primary-button>Započni rad</x-primary-button>
                    </form>
                @endif

                @if ($korisnik->id === $ticket->technician_id && $ticket->status === 'in_progress')
                    <form method="POST" action="{{ route('tickets.resi', $ticket) }}">
                        @csrf
                        <x-primary-button>Označi kao rešen</x-primary-button>
                    </form>
                @endif
                @if ($korisnik->id === $ticket->user_id && $ticket->status === 'resolved')
                    <div class="flex items-center gap-2">
                        <form method="POST" action="{{ route('tickets.potvrdi', $ticket) }}">
                            @csrf
                            <x-primary-button>Potvrdi rešenje</x-primary-button>
                        </form>
                        <form method="POST" action="{{ route('tickets.vrati', $ticket) }}">
                            @csrf
                            <x-primary-button>Vrati tehničaru</x-primary-button>
                        </form>
                    </div>
                @endif
                <a href="{{ route('tickets.index') }}" class="text-sm text-gray-600 underline">Nazad na listu</a>
            </div>
        </div>
    </div>
</x-app-layout>