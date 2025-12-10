
@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-center">Edit Review</h2>

    <form action="{{ route('reviews.update', $review->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label for="rating" class="form-label">Rating</label>
            <select name="rating" class="form-control" required>
                <option value="1" {{ $review->rating == 1 ? 'selected' : '' }}>⭐</option>
                <option value="2" {{ $review->rating == 2 ? 'selected' : '' }}>⭐⭐</option>
                <option value="3" {{ $review->rating == 3 ? 'selected' : '' }}>⭐⭐⭐</option>
                <option value="4" {{ $review->rating == 4 ? 'selected' : '' }}>⭐⭐⭐⭐</option>
                <option value="5" {{ $review->rating == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="review" class="form-label">Review</label>
            <textarea name="review" class="form-control" rows="3" required>{{ $review->review }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update Review</button>
        <a href="{{ route('reviews.my') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
