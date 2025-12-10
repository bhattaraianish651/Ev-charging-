<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Review extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'user_id',
        'station_id',
        'reservation_id',
        'rating',
        'review',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

}
