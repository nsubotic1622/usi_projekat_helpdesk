<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketStoreRequest;
use App\Http\Requests\TicketUpdateRequest;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $korisnik = $request->user();

        $tiketi = Ticket::with('category')
            ->when($korisnik->role === 'employee', fn ($upit) => $upit->where('user_id', $korisnik->id))
            ->latest()
            ->get();

        return view('ticket.index', ['tiketi' => $tiketi]);
    }

    public function create(Request $request)
    {
        return view('ticket.create', ['kategorije' => Category::all()]);
    }

    public function store(TicketStoreRequest $request)
    {
        $podaci = $request->validated();
        $podaci['status'] = 'new';
        $podaci['user_id'] = $request->user()->id;

        $tiket = Ticket::create($podaci);

        return redirect()->route('tickets.show', $tiket)
            ->with('success', 'Kvar je uspešno prijavljen.');
    }

    public function show(Request $request, Ticket $ticket)
    {
        return view('ticket.show', [
            'ticket' => $ticket,
            'tehnicari' => User::where('role', 'technician')->get(),
        ]);
    }

    public function edit(Request $request, Ticket $ticket)
    {
        return view('ticket.edit', [
            'ticket' => $ticket,
        ]);
    }

    public function update(TicketUpdateRequest $request, Ticket $ticket)
    {
        $ticket->update($request->validated());

        $request->session()->flash('ticket.id', $ticket->id);

        return redirect()->route('tickets.index');
    }

    public function destroy(Request $request, Ticket $ticket)
    {
        $ticket->delete();

        return redirect()->route('tickets.index');
    }

    public function dodeli(Request $request, Ticket $ticket)
    {
        abort_unless($request->user()->role === 'admin', 403);
        abort_unless($ticket->mozeDaPrelaziU('assigned'), 422);

        $podaci = $request->validate([
            'technician_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'technician')],
        ]);

        $ticket->update(['technician_id' => $podaci['technician_id'], 'status' => 'assigned']);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Tiket je dodeljen tehničaru.');
    }

    public function zapocni(Request $request, Ticket $ticket)
    {
        abort_unless($request->user()->id === $ticket->technician_id, 403);
        abort_unless($ticket->mozeDaPrelaziU('in_progress'), 422);

        $ticket->update(['status' => 'in_progress']);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Rad na tiketu je započet.');
    }

    public function resi(Request $request, Ticket $ticket)
    {
        abort_unless($request->user()->id === $ticket->technician_id, 403);
        abort_unless($ticket->mozeDaPrelaziU('resolved'), 422);

        $ticket->update(['status' => 'resolved', 'resolved_at' => now()]);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Tiket je označen kao rešen.');
    }

    public function potvrdi(Request $request, Ticket $ticket)
    {
        abort_unless($request->user()->id === $ticket->user_id, 403);
        abort_unless($ticket->mozeDaPrelaziU('closed'), 422);

        $ticket->update(['status' => 'closed']);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Rešenje je potvrđeno, tiket je zatvoren.');
    }

    public function vrati(Request $request, Ticket $ticket)
    {
        abort_unless($request->user()->id === $ticket->user_id, 403);
        abort_unless($ticket->status === 'resolved', 422);

        $ticket->update(['status' => 'in_progress', 'resolved_at' => null]);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Tiket je vraćen tehničaru na dalji rad.');
    }
}
