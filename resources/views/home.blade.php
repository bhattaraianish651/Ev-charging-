
@extends('layouts.app')

@section('title','EVCharge — Home')

@section('content')

<!-- Hero Section -->
<section class="py-5 text-center bg-light">
  <div class="container">
    <h1 class="display-5 fw-bold">⚡ Power the Future — Charge Smarter</h1>
    <p class="lead mb-4">Find stations, start a session, and pay securely — all from one app.</p>
    <a href="{{ route('stations.index') }}" class="btn btn-primary btn-lg me-2">🔍 Find Stations</a>
    <a href="#featured-stations" class="btn btn-outline-secondary btn-lg">ℹ️ Featured Stations</a>
  </div>
</section>

<!-- Featured Stations Section -->
<section class="container my-5" id="featured-stations">
  <h3 class="mb-4">⚡ Featured Stations</h3>
  <div class="row">
    @foreach($stations as $station)
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <!-- Station Image -->
          @if($station->image)
            <img src="{{ asset('uploads/stations/'.$station->image) }}" 
                 class="card-img-top" 
                 alt="{{ $station->name }}">
          @endif
          
          <div class="card-body">
            <h5 class="fw-bold">{{ $station->name }}</h5>
            <p class="mb-1">📍 Location: <strong>{{ $station->location }}</strong></p>
            <p class="mb-1">🔌 Charger Type: <strong>{{ $station->charger_type }}</strong></p>
            <p class="mb-1">⚡ Capacity: <strong>{{ $station->capacity }} kW</strong></p>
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
</section>

 

@endsection
