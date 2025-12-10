
@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h1 class="mb-4 text-center">Proceed to Charging</h1>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <h4 class="card-title mb-3">Reservation Details</h4>
            <ul class="list-group mb-4">
                <li class="list-group-item"><strong>Station:</strong> {{ $reservation->station->name }}</li>
                <li class="list-group-item"><strong>Date:</strong> {{ $reservation->date }}</li>
                <li class="list-group-item"><strong>Time Slot:</strong> {{ $reservation->time_slot }}</li>
                <li class="list-group-item"><strong>Status:</strong> 
                    <span class="badge bg-success">Approved</span>
                </li>
            </ul>

            <div class="text-center">
                <h5 class="mb-3">🚗 Your charging session can begin now!</h5>
                <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Back to My Reservations</a>
                <a href="{{ route('charging.start',$reservation->id) }}" class="btn btn-primary">Start Charging</a>
</div>
            </div>
        </div>
    </div>
</div>
@endsection
