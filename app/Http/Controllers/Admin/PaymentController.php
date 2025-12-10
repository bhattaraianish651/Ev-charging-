<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    //
    public function index()
    {
        // Load payments with associated user
        $payments = Payment::with('user')->orderBy('created_at', 'desc')->paginate(25);

        return view('admin.payments.index', compact('payments'));
    }
}
