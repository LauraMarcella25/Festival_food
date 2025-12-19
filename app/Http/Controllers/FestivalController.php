<?php

namespace App\Http\Controllers;

use App\Models\Festival;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FestivalController extends Controller
{
    /**
     * Display a listing of festivals
     */
    public function index()
    {
        $festivals = Festival::orderBy('created_at', 'desc')->get();
        return view('admin.festivals.index', compact('festivals'));
    }

    /**
     * Show the form for creating a new festival
     */
    public function create()
    {
        return view('admin.festivals.create');
    }

    /**
     * Store a newly created festival
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'ticket_price' => 'required|numeric|min:0',
            'ticket_name' => 'required_if:ticket_price,0|nullable|string|max:255',
            'ticket_quota' => 'required_if:ticket_price,0|nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Tentukan apakah festival gratis atau berbayar
        $isFree = $request->ticket_price == 0;

        // Buat festival
        $festival = Festival::create([
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_free' => $isFree,
            'created_at' => now(),
        ]);

        // Jika berbayar, buat ticket
        if (!$isFree) {
            Ticket::create([
                'festival_id' => $festival->festival_id,
                'ticket_name' => $request->ticket_name ?? 'Tiket Festival',
                'price' => $request->ticket_price,
                'quota' => $request->ticket_quota ?? 9999,
            ]);
        }

        return redirect()->route('admin.festivals.index')
            ->with('success', 'Festival berhasil ditambahkan!');
    }

    /**
     * Display the specified festival
     */
    public function show(Festival $festival)
    {
        $festival->load('tickets', 'tenants.menus');
        return view('admin.festivals.show', compact('festival'));
    }

    /**
     * Show the form for editing the specified festival
     */
    public function edit(Festival $festival)
    {
        $festival->load('tickets');
        return view('admin.festivals.edit', compact('festival'));
    }

    /**
     * Update the specified festival
     */
    public function update(Request $request, Festival $festival)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'ticket_price' => 'required|numeric|min:0',
            'ticket_name' => 'required_if:ticket_price,0|nullable|string|max:255',
            'ticket_quota' => 'required_if:ticket_price,0|nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $isFree = $request->ticket_price == 0;

        $festival->update([
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_free' => $isFree,
        ]);

        // Update atau buat ticket jika berbayar
        if (!$isFree) {
            $ticket = $festival->tickets()->first();
            if ($ticket) {
                $ticket->update([
                    'ticket_name' => $request->ticket_name ?? 'Tiket Festival',
                    'price' => $request->ticket_price,
                    'quota' => $request->ticket_quota ?? $ticket->quota,
                ]);
            } else {
                Ticket::create([
                    'festival_id' => $festival->festival_id,
                    'ticket_name' => $request->ticket_name ?? 'Tiket Festival',
                    'price' => $request->ticket_price,
                    'quota' => $request->ticket_quota ?? 9999,
                ]);
            }
        } else {
            // Hapus ticket jika menjadi gratis
            $festival->tickets()->delete();
        }

        return redirect()->route('admin.festivals.index')
            ->with('success', 'Festival berhasil diperbarui!');
    }

    /**
     * Remove the specified festival
     */
    public function destroy(Festival $festival)
    {
        $festival->delete();
        return redirect()->route('admin.festivals.index')
            ->with('success', 'Festival berhasil dihapus!');
    }
}
