<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChargingSession extends Model
{
    //
     use HasFactory;
     protected $fillable = [
        'reservation_id','user_id','start_time','end_time',
        'status','energy_used','cost','payment_status','transaction_id'
    ];
     protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];


    public function reservation(){
        return $this->belongsTo(Reservation::class);
    }

    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }
    public function station()
{
    return $this->belongsTo(Station::class, 'station_id');
}


}
