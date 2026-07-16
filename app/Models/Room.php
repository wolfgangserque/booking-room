<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['plant_id', 'room_code', 'name', 'type', 'capacity', 'location', 'image_path'])]
class Room extends Model
{
    public function plant(){
        return $this->belongsTo(Plant::class);
    }

    public function media()
    {
        return $this->belongsToMany(Media::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
