
@extends('layouts.app')

@section('title')

@section('content')
<div class="container my-5">
  <div class="card shadow-lg border-0">

    <!-- Station Image Full Width, Full Cover -->
    @if($station->image)
      <div class="station-image-wrapper">
        <img src="{{ asset('uploads/stations/'.$station->image) }}" 
             class="station-img" 
             alt="{{ $station->name }}">
      </div>
    @endif

    <div class="card-body text-center">
      <h2 class="fw-bold mb-3">{{ $station->name }}</h2>

      <p class="mb-2">📍 <strong>Location:</strong> {{ $station->location }}</p>
      <p class="mb-2">🔌 <strong>Charger Type:</strong> {{ $station->charger_type }}</p>
      <p class="mb-2">⚡ <strong>Capacity:</strong> {{ $station->capacity }} kW</p>

      <span class="badge {{ $station->status ? 'bg-success':'bg-danger' }}">
        {{ $station->status ? 'Available':'Unavailable' }}
      </span>
    </div>

    <div class="card-footer d-flex justify-content-center gap-3 bg-white">
      <a href="{{ route('stations.index') }}" class="btn btn-secondary btn-lg">⬅ Back to All Stations</a>
      <a href="{{ route('reservations.create', ['station' => $station->id]) }}" class="btn btn-primary btn-lg">
    Reserve Slot
</a>

    </div>
  </div>
</div>

<style>
  .station-image-wrapper {
    width: 100%;
    max-height: 400px;
    overflow: hidden;
    border-top-left-radius: 0.5rem;
    border-top-right-radius: 0.5rem;
  }

  .station-img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* fills container, crops if needed */
    object-position: center center; /* shows middle of image */
    display: block;
    transition: transform 0.3s ease;
  }

  .station-img:hover {
    transform: scale(1.05);
  }

  .card-body h2 {
    font-size: 2rem;
    color: #0d6efd;
  }

  .card-body p {
    font-size: 1.1rem;
  }

  .badge {
    font-size: 1rem;
    padding: 0.5rem 0.8rem;
  }

  .card-footer .btn {
    min-width: 150px;
    font-size: 1rem;
    font-weight: 500;
  }

  @media (max-width: 768px) {
    .card-footer {
      flex-direction: column;
      gap: 0.5rem;
    }
    .card-footer .btn {
      width: 100%;
    }
  }
</style>
@endsection
