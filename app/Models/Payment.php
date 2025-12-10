<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'user_id',
        'charging_session_id',
        'method',
        'amount',
        'status',
        'transaction_id'
    ];

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    // Relationship with ChargingSession
    public function chargingSession()
    {
        return $this->belongsTo(ChargingSession::class);
    }
}
