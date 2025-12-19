<?php

namespace App\Http\Controllers;

use App\Models\Festival;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TicketController extends Controller
{
    /**
     * Display a listing of tickets for a festival
     */
    public function index(Festival $festival)
    {
        $tickets = $festival->tickets;
        return view('admin.tickets.index', compact('festival', 'tickets'));
    }

    /**
     * Show the form for creating a new ticket
     */
    public function create(Festival $festival)
    {
        return view('admin.tickets.create', compact('festival'));
    }

    /**
     * Store a newly created ticket
     */
    public function store(Request $request, Festival $festival)
    {
        $validator = Validator::make($request->all(), [
            'ticket_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quota' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Ticket::create([
            'festival_id' => $festival->festival_id,
            'ticket_name' => $request->ticket_name,
            'price' => $request->price,
            'quota' => $request->quota,
        ]);

        return redirect()->route('admin.festivals.tickets.index', $festival->festival_id)
            ->with('success', 'Tiket berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified ticket
     */
    public function edit(Festival $festival, Ticket $ticket)
    {
        return view('admin.tickets.edit', compact('festival', 'ticket'));
    }

    /**
     * Update the specified ticket
     */
    public function update(Request $request, Festival $festival, Ticket $ticket)
    {
        $validator = Validator::make($request->all(), [
            'ticket_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quota' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $ticket->update([
            'ticket_name' => $request->ticket_name,
            'price' => $request->price,
            'quota' => $request->quota,
        ]);

        return redirect()->route('admin.festivals.tickets.index', $festival->festival_id)
            ->with('success', 'Tiket berhasil diperbarui!');
    }

    /**
     * Remove the specified ticket
     */
    public function destroy(Festival $festival, Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('admin.festivals.tickets.index', $festival->festival_id)
            ->with('success', 'Tiket berhasil dihapus!');
    }
}
