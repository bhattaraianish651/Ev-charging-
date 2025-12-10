
@extends('layouts.admin')

@section('title','Charging Stations')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between mb-3">
        <h2>Charging Stations</h2>
        <a href="{{ route('admin.stations.create') }}" class="btn btn-primary">Add Station</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @foreach($stations as $station)
        <div class="col-md-4 mb-4">
            <div class="card">
                @if($station->image)
                    <img src="{{ asset('uploads/stations/'.$station->image) }}" class="card-img-top" style="height:200px; object-fit:cover;">
                @else
                    <img src="{{ asset('uploads/stations/default.png') }}" class="card-img-top" style="height:200px; object-fit:cover;">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $station->name }}</h5>
                    <p class="card-text">
                        Location: {{ $station->location }}<br>
                        Type: {{ $station->charger_type }}<br>
                        Capacity: {{ $station->capacity }}<br>
                        Status: {{ $station->status ? 'Active' : 'Inactive' }}
                    </p>
                    <a href="{{ route('admin.stations.edit', $station->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.stations.destroy', $station->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{ $stations->links() }}
</div>
@endsection
