<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ChargingSession;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChargingSessionController extends Controller
{
    //
   
     public function start($reservationId)
    {
        $reservation = Reservation::findOrFail($reservationId);

        if ($reservation->status !== 'approved') {
            return redirect()->back()->with('error', 'Reservation must be approved first!');
        }

        $existing = ChargingSession::where('reservation_id', $reservationId)
            ->where('status', 'running')
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Charging session already running.');
        }

        $session = ChargingSession::create([
            'reservation_id' => $reservation->id,
            'user_id' => Auth::id(),
            'start_time' => now(),
            'status' => 'running',
        ]);

        return redirect()->route('charging.show', $session->id)
                         ->with('success', 'Charging started!');
    }

    // Show charging session details
    public function show($id)
    {
        $session = ChargingSession::findOrFail($id);
        return view('charging.show', compact('session'));
    }

    
  
    public function stop($id)
{
    $session = ChargingSession::findOrFail($id);

    if ($session->status === 'completed') {
        return redirect()->back()->with('error', 'Session already completed.');
    }

    $end = now();

    // Duration in minutes
    $durationMinutes = $end->diffInMinutes($session->start_time);

    // Avoid zero or negative duration (minimum 1 minute)
    $durationMinutes = max($durationMinutes, 1);

    // Energy used: 0.2 kWh per minute
    $energyUsed = $durationMinutes * 0.2;

    // Cost: Rs 15 per kWh
    $rate = 15;
    $totalCost = $energyUsed * $rate;

    // Round values
    $energyUsed = round($energyUsed, 2);
    $totalCost = round($totalCost, 0);

    $session->update([
        'end_time' => $end,
        'status' => 'completed',
        'energy_used' => $energyUsed,
        'cost' => $totalCost,
        'payment_status' => 'pending',
    ]);

    return redirect()->route('charging.show', $session->id)
                     ->with('success', 'Charging stopped! Proceed to payment.');
                     //payment.show
}
}