
@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-center">My Reviews</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Station</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $rev)
                <tr>
                    <td>{{ $rev->station->name }}</td>
                    <td>{{ str_repeat('⭐', $rev->rating) }}</td>
                    <td>{{ $rev->review }}</td>
                    <td>{{ $rev->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="{{ route('reviews.edit', $rev->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('reviews.destroy', $rev->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete this review?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">No reviews yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
