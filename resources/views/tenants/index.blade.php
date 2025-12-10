@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Tenants List</h2>
    <a href="{{ route('tenants.create') }}" class="btn btn-primary">Add Tenant</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>PG / Room</th>
            <th>Join Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tenants as $tenant)
        <tr>
            <td>{{ $tenant->id }}</td>
            <td>{{ $tenant->name }}</td>
            <td>{{ $tenant->phone }}</td>
            <td>{{ $tenant->room->pg->name }} / {{ $tenant->room->room_number }}</td>
            <td>{{ $tenant->join_date }}</td>
            <td>
                <a href="{{ route('tenants.edit', $tenant->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('tenants.destroy', $tenant->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete Tenant?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>    
</table>
@endsection
