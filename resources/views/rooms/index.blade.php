@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Rooms List</h2>
    <a href="{{ route('rooms.create') }}" class="btn btn-primary">Add Room</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>PG</th>
            <th>Room Number</th>
            <th>Capacity</th>
            <th>Occupied</th>
            <th>Rent</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rooms as $room)
        <tr>
            <td>{{ $room->id }}</td>
            <td>{{ $room->pg->name }}</td>
            <td>{{ $room->room_number }}</td>
            <td>{{ $room->capacity }}</td>
            <td>{{ $room->occupied }}</td>
            <td>{{ $room->rent }}</td>
            <td>
                <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete Room?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
