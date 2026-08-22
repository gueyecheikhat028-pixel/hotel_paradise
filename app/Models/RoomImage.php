<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomImage extends Model
{
    protected $fillable = ['room_id', 'path', 'order'];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

}
