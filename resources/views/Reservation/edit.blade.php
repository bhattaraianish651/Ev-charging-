
@extends('layouts.app')

@section('title','Edit Reservation')

@section('content')
<div class="container mt-5">
    <h2>Edit Reservation: Station {{ $reservation->station->name ?? 'Station' }}</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('reservations.update', $reservation->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="date" class="form-label">Select Date</label>
            <input type="date" name="date" id="date" class="form-control" value="{{ $reservation->date }}" required>
            @error('date')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="time_slot" class="form-label">Select Time Slot</label>
            <select name="time_slot" id="time_slot" class="form-control" required>
                <option value="09:00 - 10:00" {{ $reservation->time_slot == '09:00 - 10:00' ? 'selected' : '' }}>09:00 - 10:00</option>
                <option value="10:00 - 11:00" {{ $reservation->time_slot == '10:00 - 11:00' ? 'selected' : '' }}>10:00 - 11:00</option>
                <option value="11:00 - 12:00" {{ $reservation->time_slot == '11:00 - 12:00' ? 'selected' : '' }}>11:00 - 12:00</option>
                <option value="12:00 - 13:00" {{ $reservation->time_slot == '12:00 - 13:00' ? 'selected' : '' }}>12:00 - 13:00</option>
                <option value="13:00 - 14:00" {{ $reservation->time_slot == '13:00 - 14:00' ? 'selected' : '' }}>13:00 - 14:00</option>
                <option value="14:00 - 15:00" {{ $reservation->time_slot == '14:00 - 15:00' ? 'selected' : '' }}>14:00 - 15:00</option>
            </select>
            @error('time_slot')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Update Reservation</button>
        <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
