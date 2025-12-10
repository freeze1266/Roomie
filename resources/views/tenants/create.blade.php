@extends('layouts.app')

@section('content')
<h2>Add Tenant</h2>

<form action="{{ route('tenants.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>PG / Room</label>
        <select name="room_id" class="form-control" required>
            @foreach($rooms as $room)
                <option value="{{ $room->id }}">{{ $room->pg->name }} / {{ $room->room_number }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>
    <div class="mb-3">
        <label>ID Proof</label>
        <input type="file" name="id_proof" class="form-control">
    </div>
    <div class="mb-3">
        <label>Join Date</label>
        <input type="date" name="join_date" class="form-control" required>
    </div>
    <button class="btn btn-success">Save</button>
</form>
@endsection
