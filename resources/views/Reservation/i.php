
@extends('layouts.app')
@section('content')
<div class="container my-5">
    <h1 class="mb-4 text-center">My Reservations</h1>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Station</th>
                    <th>Date</th>
                    <th>Time Slot</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $res)
                <tr>
                    <td>{{ $res->station->name }}</td>
                    <td>{{ $res->date }}</td>
                    <td>{{ $res->time_slot }}</td>
                    <td>
                        @switch($res->status)
                            @case('pending') <span class="badge bg-warning">Pending</span> @break
                            @case('approved') <span class="badge bg-success">Approved</span> @break
                            @case('cancelled') <span class="badge bg-danger">Cancelled</span> @break
                            @default <span class="badge bg-info">{{ ucfirst($res->status) }}</span>
                        @endswitch
                    </td>
                    <td class="text-center">
                        @if($res->status === 'pending')
                            <a href="{{ route('reservations.edit', $res->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('reservations.destroy', $res->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this reservation?')">
                                    Delete
                                </button>
                            </form>
                        @elseif($res->status === 'approved')
                            <a href="{{ route('reservations.proceed', $res->id) }}" class="btn btn-sm btn-success">
                                Proceed to Charging
                            </a>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No reservations found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
