@extends('layouts.app')

@section('content')
<h2>Add Room</h2>

<form action="{{ route('rooms.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>PG</label>
        <select name="pg_id" class="form-control" required>
            @foreach($pgs as $pg)
                <option value="{{ $pg->id }}">{{ $pg->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Room Number</label>
        <input type="text" name="room_number" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Capacity</label>
        <input type="number" name="capacity" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Rent</label>
        <input type="number" name="rent" class="form-control" required>
    </div>
    <button class="btn btn-success">Save</button>
</form>
@endsection
