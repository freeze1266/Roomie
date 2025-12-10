@extends('layouts.app')

@section('content')
<h2>Add PG</h2>

<form action="{{ route('pgs.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Address</label>
        <input type="text" name="address" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>City</label>
        <input type="text" name="city" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Owner Name</label>
        <input type="text" name="owner_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Owner Phone</label>
        <input type="text" name="owner_phone" class="form-control" required>
    </div>
    <button class="btn btn-success">Save</button>
</form>
@endsection
