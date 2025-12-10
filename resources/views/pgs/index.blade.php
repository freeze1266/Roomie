@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>PG List</h2>
    <a href="{{ route('pgs.create') }}" class="btn btn-primary">Add PG</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>City</th>
            <th>Owner</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pgs as $pg)
        <tr>
            <td>{{ $pg->id }}</td>
            <td>{{ $pg->name }}</td>
            <td>{{ $pg->address }}</td>
            <td>{{ $pg->city }}</td>
            <td>{{ $pg->owner_name }}</td>
            <td>{{ $pg->owner_phone }}</td>
            <td>
                <a href="{{ route('pgs.edit', $pg->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('pgs.destroy', $pg->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete PG?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
