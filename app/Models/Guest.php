<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_date',
        'name',
        'total_person',
        'booking_id',
        'nationality',
        'room_number',
        'check_in_date',
        'check_out_date',
        'total_nights',
        'rate',
        'payment_total',
        'type',
        'status',
        'notes',
        'early_checkout_reason',
        'created_by',
    ];

    protected $casts = [
        'registration_date' => 'date',
        'check_in_date' => 'date',
        'check_out_date' => 'date',
        'rate' => 'decimal:2',
        'payment_total' => 'decimal:2',
    ];

    /**
     * Get the user who registered this guest.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the rooms associated with this guest.
     */
    public function rooms(): BelongsToMany
    {
        return $this->belongsToMany(Room::class, 'guest_room')->withTimestamps();
    }
}
