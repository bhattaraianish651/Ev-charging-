<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
   
     public function create($stationId)
    {
        $station = Station::findOrFail($stationId);
        return view('reservation.create', compact('station'));
    }

    // Store new reservation
    public function store(Request $request, $stationId)
    {
        $request->validate([
            'date' => 'required|date',
            'time_slot' => 'required'
        ]);

        // Check if same date and time_slot is already reserved
        $existing = Reservation::where('station_id', $stationId)
            ->where('date', $request->date)
            ->where('time_slot', $request->time_slot)
            ->first();

        if ($existing) {
            return back()->with('error', 'This date and time slot is already reserved.');
        }

        Reservation::create([
            'user_id' => Auth::id(),
            'station_id' => $stationId,
            'date' => $request->date,
            'time_slot' => $request->time_slot,
            'status' => 'pending'
        ]);

        return redirect()->route('reservations.index')->with('success', 'Reservation created successfully.');
    }

    // List all reservations of logged-in user
    public function index()
    {
        $reservations = Reservation::where('user_id', Auth::id())->get();
        return view('reservation.index', compact('reservations'));
    }
       
    

    // Show edit form
    public function edit($id)
    {
        $reservation = Reservation::findOrFail($id);

        // Only allow edit if pending
        if ($reservation->status !== 'pending') {
            return back()->with('error', 'You can only edit pending reservations.');
        }

        return view('reservation.edit', compact('reservation'));
    }

    // Update reservation
    public function update(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);

        if ($reservation->status !== 'pending') {
            return back()->with('error', 'You can only update pending reservations.');
        }

        $request->validate([
            'date' => 'required|date',
            'time_slot' => 'required'
        ]);

        // Check if new date and time_slot is already reserved
        $existing = Reservation::where('station_id', $reservation->station_id)
            ->where('date', $request->date)
            ->where('time_slot', $request->time_slot)
            ->where('id', '!=', $reservation->id)
            ->first();

        if ($existing) {
            return back()->with('error', 'This date and time slot is already reserved.');
        }

        $reservation->update([
            'date' => $request->date,
            'time_slot' => $request->time_slot
        ]);

        return redirect()->route('reservations.index')->with('success', 'Reservation updated successfully.');
    }

    // Delete reservation
    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);

        if ($reservation->status !== 'pending') {
            return back()->with('error', 'You can only delete pending reservations.');
        }

        $reservation->delete();
        return back()->with('success', 'Reservation deleted successfully.');
    }
     
    
   /* public function proceed($id)
{
    $reservation = Reservation::where('id', $id)
        ->where('user_id', Auth::id()) // only allow owner
        ->firstOrFail();

    if ($reservation->status !== 'approved') {
        return redirect()->route('reservations.index')
            ->with('error', 'You cannot proceed. Reservation is not approved.');
    }

    return view('reservation.proceed', compact('reservation'));
}*/


public function proceed($id)
{
    $reservation = Reservation::with('chargingSession')
        ->where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    // Check if payment is done
    if ($reservation->chargingSession &&
        in_array($reservation->chargingSession->payment_status, ['paid', 'cod'])) {
        return redirect()->route('reservations.index')
            ->with('error', 'Charging is already completed.');
    }

    if ($reservation->status !== 'approved') {
        return redirect()->route('reservations.index')
            ->with('error', 'You cannot proceed. Reservation is not approved.');
    }

    return view('reservation.proceed', compact('reservation'));
}



  
    

}
