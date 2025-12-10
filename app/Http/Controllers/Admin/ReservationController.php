<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    //
     // Show all reservations
  
      
      public function index()
    {
        $reservations = Reservation::with(['user', 'station'])->latest()->get();
        return view('admin.reservations.index', compact('reservations'));
    }
        
    
    

    // Update reservation status
   
    public function updateStatus(Request $request, $id)
{
    // Validation
    $request->validate([
        'status' => 'required|in:pending,approved,cancelled',
    ]);

    $reservation = Reservation::findOrFail($id);

    // Database मा lowercase मा save गर्नुहोस्
    $reservation->status = strtolower($request->status);
    $reservation->save();

    return back()->with('success', 'Reservation status updated successfully.');
}
}