
@extends('layouts.admin') <!-- Or your admin layout -->

@section('content')
<div class="container my-5">
    <h1 class="mb-4 text-center">User Reviews</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Station</th>
                    <th>Reservation Date</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                <tr>
                    <td>{{ $review->user->name }}</td>
                    <td>{{ $review->user->email }}</td>
                    <td>{{ $review->station->name }}</td>
                    <td>{{ $review->reservation->date }}</td>
                    <td>
                        @for($i=1; $i<=$review->rating; $i++) ⭐ @endfor
                    </td>
                    <td>{{ $review->review }}</td>
                    <td class="text-center">
                        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">No reviews found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
