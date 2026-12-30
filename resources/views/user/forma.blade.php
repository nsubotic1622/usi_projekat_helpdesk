@csrf

<div>
    <x-input-label for="name" value="Ime i prezime" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $korisnik->name ?? '')" required />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div>
    <x-input-label for="email" value="E-pošta" />
    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $korisnik->email ?? '')" required />
    <x-input-error :messages="$errors->get('email')" class="mt-2" />
</div>

<div>
    <x-input-label for="password" value="Lozinka (kod izmene ostavi prazno da ostane ista)" />
    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" :required="! isset($korisnik)" />
    <x-input-error :messages="$errors->get('password')" class="mt-2" />
</div>

<div>
    <x-input-label for="role" value="Uloga" />
    <select id="role" name="role" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
        @foreach (['employee' => 'Zaposleni', 'technician' => 'Tehničar', 'admin' => 'Administrator'] as $vrednost => $naziv)
            <option value="{{ $vrednost }}" @selected(old('role', $korisnik->role ?? 'employee') === $vrednost)>{{ $naziv }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('role')" class="mt-2" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>Sačuvaj</x-primary-button>
    <a href="{{ route('users.index') }}" class="text-sm text-gray-600 underline">Otkaži</a>
</div>