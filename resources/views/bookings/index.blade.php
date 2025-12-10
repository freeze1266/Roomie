@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Bookings List</h2>
    <a href="{{ route('bookings.create') }}" class="btn btn-primary">Add Booking</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tenant</th>
            <th>PG / Room</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Amount Paid</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bookings as $booking)
        <tr>
            <td>{{ $booking->id }}</td>
            <td>{{ $booking->tenant->name }}</td>
            <td>{{ $booking->room->pg->name }} / {{ $booking->room->room_number }}</td>
            <td>{{ $booking->start_date }}</td>
            <td>{{ $booking->end_date ?? '-' }}</td>
            <td>{{ $booking->amount_paid }}</td>
            <td>
                <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete Booking?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
