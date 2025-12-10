@extends('layouts.app')

@section('content')
<h2>Edit PG</h2>

<form action="{{ route('pgs.update', $pg->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $pg->name }}" required>
    </div>
    <div class="mb-3">
        <label>Address</label>
        <input type="text" name="address" class="form-control" value="{{ $pg->address }}" required>
    </div>
    <div class="mb-3">
        <label>City</label>
        <input type="text" name="city" class="form-control" value="{{ $pg->city }}" required>
    </div>
    <div class="mb-3">
        <label>Owner Name</label>
        <input type="text" name="owner_name" class="form-control" value="{{ $pg->owner_name }}" required>
    </div>
    <div class="mb-3">
        <label>Owner Phone</label>
        <input type="text" name="owner_phone" class="form-control" value="{{ $pg->owner_phone }}" required>
    </div>
    <button class="btn btn-success">Update</button>
</form>
@endsection
