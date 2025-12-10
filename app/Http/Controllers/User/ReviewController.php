<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    //
    
    
     public function store(Request $request, $reservationId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        $reservation = Reservation::with('station')->findOrFail($reservationId);

        // Check if user owns this reservation
        if ($reservation->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        // Prevent duplicate reviews
        if (Review::where('reservation_id', $reservationId)->exists()) {
            return redirect()->back()->with('error', 'You already reviewed this session.');
        }
         Review::create([
            'user_id' => Auth::id(),
            'station_id' => $reservation->station_id,
            'reservation_id' => $reservationId,
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return redirect()->back()->with('success', 'Review submitted successfully!');
    }

     public function myReviews() {
        $reviews = Review::with('station')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('reviews.index', compact('reviews'));
    }

    // Edit review
    public function edit($id) {
        $review = Review::where('user_id', Auth::id())->findOrFail($id);
        return view('reviews.edit', compact('review'));
    }

    // Update review
    public function update(Request $request, $id) {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:1000',
        ]);
        $review = Review::where('user_id', Auth::id())->findOrFail($id);
        $review->update($request->only('rating', 'review'));

        return redirect()->route('reviews.my')->with('success', 'Review updated successfully!');
    }

    // Delete review
    public function destroy($id) {
        $review = Review::where('user_id', Auth::id())->findOrFail($id);
        $review->delete();

        return redirect()->route('reviews.my')->with('success', 'Review deleted successfully!');
    }

}