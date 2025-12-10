<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Station extends Model
{
    //
      use HasFactory;

    // Mass assignment fix
    protected $fillable = [
        'name',
        'location',
        'charger_type',
        'capacity',
        'status',
        'image',
    ];
     // Relation with User
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
