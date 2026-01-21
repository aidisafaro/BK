<?php

namespace App\Http\Controllers;

use App\Models\TipeTicket;
use Illuminate\Http\Request;

class TipeTicketController extends Controller
{
    // Display a listing of tipe tikets
    public function index()
    {
        $tipeTickets = TipeTicket::paginate(10);
        return view('tipe-tiket.index', compact('tipeTickets'));
    }

    // Show the form for creating a new tipe tiket
    public function create()
    {
        return view('tipe-tiket.create');
    }

    // Store a newly created tipe tiket in database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_tikets',
            'deskripsi' => 'nullable|string',
        ]);

        TipeTicket::create($validated);

        return redirect()->route('tipe-tiket.index')
                        ->with('success', 'Tipe tiket berhasil ditambahkan.');
    }

    // Display the specified tipe tiket
    public function show(TipeTicket $tipeTicket)
    {
        return view('tipe-tiket.show', compact('tipeTicket'));
    }

    // Show the form for editing the specified tipe tiket
    public function edit(TipeTicket $tipeTicket)
    {
        return view('tipe-tiket.edit', compact('tipeTicket'));
    }

    // Update the specified tipe tiket in database
    public function update(Request $request, TipeTicket $tipeTicket)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_tikets,nama,' . $tipeTicket->id,
            'deskripsi' => 'nullable|string',
        ]);

        $tipeTicket->update($validated);

        return redirect()->route('tipe-tiket.index')
                        ->with('success', 'Tipe tiket berhasil diperbarui.');
    }

    // Remove the specified tipe tiket from database
    public function destroy(TipeTicket $tipeTicket)
    {
        $tipeTicket->delete();

        return redirect()->route('tipe-tiket.index')
                        ->with('success', 'Tipe tiket berhasil dihapus.');
    }
}
