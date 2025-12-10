<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StationController extends Controller
{
    //
      public function home()
    {
        $stations = Station::latest()->take(3)->get(); // Featured stations
        return view('home', compact('stations'));
    }

    // All stations page
    public function index()
    {
        $stations = Station::all();
        return view('stations.index', compact('stations'));
    }
    public function show($id)
    {
       
         if (Auth::id()) {  // Returns user ID if logged in, null otherwise
            $station = Station::findOrFail($id);
            return view('stations.show', compact('station'));
        } else {
            return redirect()->route('login')->with('error', 'You must login to view this page.');
        }
        
    }

}
