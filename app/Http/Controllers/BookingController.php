<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Tenant;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('tenant','room.pg')->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $tenants = Tenant::all();
        $rooms = Room::with('pg')->get();
        return view('bookings.create', compact('tenants','rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'room_id' => 'required|exists:rooms,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'amount_paid' => 'required|numeric|min:0',
        ]);

        Booking::create($request->all());
        return redirect()->route('bookings.index')->with('success', 'Booking added successfully.');
    }

    public function edit(Booking $booking)
    {
        $tenants = Tenant::all();
        $rooms = Room::with('pg')->get();
        return view('bookings.edit', compact('booking','tenants','rooms'));
    }

    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'room_id' => 'required|exists:rooms,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'amount_paid' => 'required|numeric|min:0',
        ]);

        $booking->update($request->all());
        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
    }
}
