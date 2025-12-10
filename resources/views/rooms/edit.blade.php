@extends('layouts.app')

@section('content')
<h2>Edit Room</h2>

<form action="{{ route('rooms.update', $room->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>PG</label>
        <select name="pg_id" class="form-control" required>
            @foreach($pgs as $pg)
                <option value="{{ $pg->id }}" {{ $pg->id == $room->pg_id ? 'selected' : '' }}>{{ $pg->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Room Number</label>
        <input type="text" name="room_number" class="form-control" value="{{ $room->room_number }}" required>
    </div>
    <div class="mb-3">
        <label>Capacity</label>
        <input type="number" name="capacity" class="form-control" value="{{ $room->capacity }}" required>
    </div>
    <div class="mb-3">
        <label>Rent</label>
        <input type="number" name="rent" class="form-control" value="{{ $room->rent }}" required>
    </div>
    <button class="btn btn-success">Update</button>
</form>
@endsection
