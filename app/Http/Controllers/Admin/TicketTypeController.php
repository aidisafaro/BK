<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TicketType;
use Illuminate\Http\Request;

class TicketTypeController extends Controller
{
    public function index()
    {
        return view('admin.ticket-types.index', [
            'ticketTypes' => TicketType::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:Reguler,VIP,Early Bird'
        ]);

        TicketType::create($request->only(['name', 'type']));

        return back()->with('success', 'Tipe tiket berhasil ditambahkan');
    }

    public function update(Request $request, TicketType $ticketType)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:Reguler,VIP,Early Bird'
        ]);

        $ticketType->update($request->only(['name', 'type']));

        return back()->with('success', 'Tipe tiket berhasil diperbarui');
    }

    public function destroy(TicketType $ticketType)
    {
        $ticketType->delete();

        return back()->with('success', 'Tipe tiket berhasil dihapus');
    }
}
