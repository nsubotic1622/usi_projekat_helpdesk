<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function samoAdministrator(Request $request): void
    {
        abort_unless($request->user()->role === 'admin', 403);
    }

    public function index(Request $request)
    {
        $this->samoAdministrator($request);

        return view('user.index', ['korisnici' => User::orderBy('name')->get()]);
    }

    public function create(Request $request)
    {
        $this->samoAdministrator($request);

        return view('user.create');
    }

    public function store(Request $request)
    {
        $this->samoAdministrator($request);

        $podaci = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['employee', 'technician', 'admin'])],
        ]);
        $podaci['password'] = Hash::make($podaci['password']);

        User::create($podaci);

        return redirect()->route('users.index')->with('success', 'Korisnik je kreiran.');
    }

    public function edit(Request $request, User $user)
    {
        $this->samoAdministrator($request);

        return view('user.edit', ['korisnik' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $this->samoAdministrator($request);

        $podaci = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['employee', 'technician', 'admin'])],
        ]);

        if (empty($podaci['password'])) {
            unset($podaci['password']);
        } else {
            $podaci['password'] = Hash::make($podaci['password']);
        }

        $user->update($podaci);

        return redirect()->route('users.index')->with('success', 'Korisnik je izmenjen.');
    }

    public function destroy(Request $request, User $user)
    {
        $this->samoAdministrator($request);

        if ($user->id === $request->user()->id) {
            return redirect()->route('users.index')->with('greska', 'Ne možeš da obrišeš sopstveni nalog.');
        }

        $imaPovezanePodatke = Ticket::where('user_id', $user->id)->orWhere('technician_id', $user->id)->exists()
            || Comment::where('user_id', $user->id)->exists();
        if ($imaPovezanePodatke) {
            return redirect()->route('users.index')->with('greska', 'Korisnik ima povezane tikete ili komentare i ne može da se obriše.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Korisnik je obrisan.');
    }
}
