<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChargingSession;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    //
    
     public function index()
    {
        $sessions = ChargingSession::with(['user', 'station'])
            ->orderBy('start_time', 'desc')
            ->get();

        return view('admin.sessions.index', compact('sessions'));
    }
}
