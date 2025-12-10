<?php

namespace App\Http\Controllers;

use App\Models\ChargingSession;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Station;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    //
     public function index()
    {
       
        
        
        if(Auth::id()) {
            $usertype = Auth::user()->usertype;

            if($usertype == 'user'){
                return redirect()->route('home');
            }
            else if($usertype == 'admin') {
                // Total counts
                $totalUsers = User::where('usertype', 'user')->count();
                $totalStations = Station::count();
                $totalReservations = Reservation::count();
                $approvedReservations = Reservation::where('status','approved')->count();
                $rejectedReservations = Reservation::where('status','rejected')->count();

                $completedSessions = ChargingSession::where('status','completed')->count();
                $runningSessions = ChargingSession::where('status','running')->count();

                $totalRevenue = Payment::sum('amount');
                return view('admin.dashboard', compact(
                    'totalUsers', 'totalStations', 'totalReservations',
                    'approvedReservations', 'rejectedReservations',
                    'completedSessions', 'runningSessions', 'totalRevenue'
                ));
            }
            else {
                return redirect()->back();
            }
        }
        else {
            return redirect()->route('login');
        }
    }
    
}
