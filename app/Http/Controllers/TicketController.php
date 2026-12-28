<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketStoreRequest;
use App\Http\Requests\TicketUpdateRequest;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): Response
    {
        $tickets = Ticket::all();

        return view('ticket.index', [
            'tickets' => $tickets,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('ticket.create');
    }

    public function store(TicketStoreRequest $request): Response
    {
        $ticket = Ticket::create($request->validated());

        $request->session()->flash('ticket.id', $ticket->id);

        return redirect()->route('tickets.index');
    }

    public function show(Request $request, Ticket $ticket): Response
    {
        return view('ticket.show', [
            'ticket' => $ticket,
        ]);
    }

    public function edit(Request $request, Ticket $ticket): Response
    {
        return view('ticket.edit', [
            'ticket' => $ticket,
        ]);
    }

    public function update(TicketUpdateRequest $request, Ticket $ticket): Response
    {
        $ticket->update($request->validated());

        $request->session()->flash('ticket.id', $ticket->id);

        return redirect()->route('tickets.index');
    }

    public function destroy(Request $request, Ticket $ticket): Response
    {
        $ticket->delete();

        return redirect()->route('tickets.index');
    }
}
