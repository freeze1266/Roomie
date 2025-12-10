@extends('layouts.app')

@section('content')
<h2>Add Booking</h2>

<form action="{{ route('bookings.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Tenant</label>
        <select name="tenant_id" class="form-control" required>
            @foreach($tenants as $tenant)
                <option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Room</label>
        <select name="room_id" class="form-control" required>
            @foreach($rooms as $room)
                <option value="{{ $room->id }}">{{ $room->pg->name }} / {{ $room->room_number }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Start Date</label>
        <input type="date" name="start_date" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>End Date</label>
        <input type="date" name="end_date" class="form-control">
    </div>
    <div class="mb-3">
        <label>Amount Paid</label>
        <input type="number" name="amount_paid" class="form-control" required>
    </div>
    <button class="btn btn-success">Save</button>
</form>
@endsection
