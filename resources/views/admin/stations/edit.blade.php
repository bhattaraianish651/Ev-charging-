
@extends('layouts.admin')

@section('title','Edit Charging Station')

@section('content')
<div class="container mt-5">
    <h2>Edit Station</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.stations.update', $station->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $station->name }}" required>
        </div>
        <div class="mb-3">
            <label>Location</label>
            <input type="text" name="location" class="form-control" value="{{ $station->location }}" required>
        </div>
        <div class="mb-3">
            <label>Charger Type</label>
            <select name="charger_type" class="form-control" required>
                <option value="AC" {{ $station->charger_type=='AC'?'selected':'' }}>AC</option>
                <option value="DC" {{ $station->charger_type=='DC'?'selected':'' }}>DC</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Capacity</label>
            <input type="number" name="capacity" class="form-control" value="{{ $station->capacity }}" required min="1">
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="1" {{ $station->status==1?'selected':'' }}>Active</option>
                <option value="0" {{ $station->status==0?'selected':'' }}>Inactive</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Station Image</label>
            <input type="file" name="image" class="form-control">
            @if($station->image)
                <img src="{{ asset('uploads/stations/'.$station->image) }}" style="height:100px; margin-top:10px;">
            @endif
        </div>

        <button class="btn btn-primary">Update Station</button>
    </form>
</div>
@endsection
