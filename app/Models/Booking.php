<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'room_id', 'title', 'description', 'note', 'zoom_link', 'date', 'start_time', 'end_time', 'status'])]
class Booking extends Model
{
    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'booking_media');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }
}
