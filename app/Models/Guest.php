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
        'title',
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

    /**
     * Get the invoices associated with this guest.
     */
    public function invoices(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Get the room invoice associated with this guest (should be at most one).
     */
    public function roomInvoice()
    {
        return $this->hasOne(Invoice::class)->where('invoice_type', 'room');
    }

    /**
     * Get the restaurant invoices associated with this guest.
     */
    public function restoInvoices()
    {
        return $this->hasMany(Invoice::class)->where('invoice_type', 'restaurant');
    }

    /**
     * Get the formatted guest name (with title prefix).
     */
    public function getFormattedNameAttribute(): string
    {
        return ($this->title ? $this->title . ' ' : '') . $this->name;
    }
}
