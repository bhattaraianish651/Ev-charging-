
@extends('layouts.admin')

@section('title','Add Charging Station')

@section('content')
<div class="container mt-5">
    <h2>Add New Station</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.stations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Location</label>
            <input type="text" name="location" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Charger Type</label>
            <select name="charger_type" class="form-control" required>
                <option value="AC">AC</option>
                <option value="DC">DC</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Capacity</label>
            <input type="number" name="capacity" class="form-control" required min="1">
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Station Image</label>
            <input type="file" name="image" class="form-control">
        </div>
        <button class="btn btn-success">Add Station</button>
    </form>
</div>
@endsection
