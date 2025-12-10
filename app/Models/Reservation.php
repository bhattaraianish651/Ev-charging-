<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reservation extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'user_id',
        'station_id',
        'date',
        'time_slot',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function station()
    {
        return $this->belongsTo(Station::class);
    }
   
    
        /*public function chargingSessions(){
    return $this->hasOne(ChargingSession::class);
}*/
 /*public function chargingSession()
    {
        return $this->hasOne(ChargingSession::class);
    }*/
     public function chargingSession()
    {
        return $this->hasOne(ChargingSession::class, 'reservation_id', 'id');
    }

}
