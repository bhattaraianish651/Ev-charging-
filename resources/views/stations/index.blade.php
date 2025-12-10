
@extends('layouts.app')

@section('title', 'All Charging Stations')

@section('content')
<h2 class="mb-4">⚡ All Charging Stations</h2>
<div class="row">
  @foreach($stations as $station)
    <div class="col-md-4 mb-4">
      <div class="card shadow-sm h-100">
        @if($station->image)
          <img src="{{ asset('uploads/stations/'.$station->image) }}" class="card-img-top" style="height:200px; object-fit:cover;" alt="{{ $station->name }}">
        @endif
        <div class="card-body">
          <h5>{{ $station->name }}</h5>
          <p>📍 {{ $station->location }}</p>
          <span class="badge {{ $station->status ? 'bg-success':'bg-danger' }}">
            {{ $station->status ? 'Available':'Unavailable' }}
          </span>
        </div>
        <div class="card-footer text-end">
          <a href="{{ route('stations.show', $station->id) }}" class="btn btn-primary btn-sm">View Details</a>
        </div>
      </div>
    </div>
  @endforeach
</div>
@endsection
