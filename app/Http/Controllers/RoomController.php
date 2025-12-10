<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\PG;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('pg')->get();
        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        $pgs = PG::all();
        return view('rooms.create', compact('pgs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pg_id' => 'required|exists:p_gs,id',
            'room_number' => 'required',
            'capacity' => 'required|integer|min:1',
            'rent' => 'required|numeric|min:0',
        ]);

        Room::create($request->all());
        return redirect()->route('rooms.index')->with('success', 'Room added successfully.');
    }

    public function edit(Room $room)
    {
        $pgs = PG::all();
        return view('rooms.edit', compact('room','pgs'));
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([
            'pg_id' => 'required|exists:p_gs,id',
            'room_number' => 'required',
            'capacity' => 'required|integer|min:1',
            'rent' => 'required|numeric|min:0',
        ]);

        $room->update($request->all());
        return redirect()->route('rooms.index')->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully.');
    }
}
