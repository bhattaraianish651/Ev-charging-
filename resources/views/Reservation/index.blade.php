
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
                            @case('pending') 
                                <span class="badge bg-warning">Pending</span> 
                            @break

                            @case('approved') 
                                @if($res->chargingSession && in_array($res->chargingSession->payment_status, ['paid', 'cod']))
                                    <span class="badge bg-secondary">Charging Completed</span>
                                @else
                                    <span class="badge bg-success">Approved</span>
                                @endif
                            @break

                            @case('cancelled') 
                                <span class="badge bg-danger">Cancelled</span> 
                            @break

                            @default 
                                <span class="badge bg-info">{{ ucfirst($res->status) }}</span>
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
                            @if($res->chargingSession && in_array($res->chargingSession->payment_status, ['paid', 'cod']))
                                
                                {{-- Show review button only if not already reviewed --}}
                                @if(!$res->review)
                                    <!-- Button trigger modal -->
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#reviewModal{{ $res->id }}">
                                        Give Review
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade" id="reviewModal{{ $res->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('user.reviews.store', $res->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Give Review for {{ $res->station->name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="rating" class="form-label">Rating</label>
                                                            <select name="rating" class="form-control" required>
                                                                <option value="">Select Rating</option>
                                                                <option value="1">⭐</option>
                                                                <option value="2">⭐⭐</option>
                                                                <option value="3">⭐⭐⭐</option>
                                                                <option value="4">⭐⭐⭐⭐</option>
                                                                <option value="5">⭐⭐⭐⭐⭐</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="review" class="form-label">Review</label>
                                                            <textarea name="review" class="form-control" rows="3" placeholder="Write your review..." required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-success">Submit Review</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="badge bg-info">Already Reviewed</span>
                                @endif

                            @else
                                <a href="{{ route('reservations.proceed', $res->id) }}" class="btn btn-sm btn-success">
                                    Proceed to Charging
                                </a>
                            @endif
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
