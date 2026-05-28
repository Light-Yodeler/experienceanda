<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'type',
        'status',
        'notes',
    ];

    /**
     * The guests that are checked into this room.
     */
    public function guests(): BelongsToMany
    {
        return $this->belongsToMany(Guest::class, 'guest_room')->withTimestamps();
    }
}
