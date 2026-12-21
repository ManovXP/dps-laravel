<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        return view('admin.events', ['events' => Event::latest('tanggal')->paginate(15)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:180',
            'deskripsi' => 'nullable|string',
            'tanggal' => 'nullable|date',
        ]);
        Event::create($data);

        return back()->with('success', 'Event ditambahkan.');
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:180',
            'deskripsi' => 'nullable|string',
            'tanggal' => 'nullable|date',
        ]);
        $event->update($data);

        return back()->with('success', 'Event diperbarui.');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return back()->with('success', 'Event dihapus.');
    }
}
