<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_type',
        'invoice_number',
        'guest_id',
        'customer_name',
        'invoice_date',
        'subtotal',
        'discount_amount',
        'tax_percent',
        'tax_amount',
        'service_percent',
        'service_charge_amount',
        'total_amount',
        'down_payment',
        'payment_status',
        'payment_method',
        'bank_account_id',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_percent' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'service_percent' => 'decimal:2',
        'service_charge_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'down_payment' => 'decimal:2',
    ];

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    /**
     * Scope a query to only include room invoices.
     */
    public function scopeRoom($query)
    {
        return $query->where('invoice_type', 'room');
    }

    /**
     * Scope a query to only include restaurant invoices.
     */
    public function scopeRestaurant($query)
    {
        return $query->where('invoice_type', 'restaurant');
    }

    /**
     * Generate unique invoice number by type.
     */
    public static function generateInvoiceNumber(string $type): string
    {
        $date = Carbon::today()->format('Ymd');
        $initials = Setting::getValue('hotel_initials', 'ABR');
        $prefix = $type === 'room' ? "INV-{$initials}-ROOM-{$date}-" : "INV-{$initials}-RESTO-{$date}-";
        
        $lastInvoice = self::where('invoice_type', $type)
            ->whereDate('created_at', Carbon::today())
            ->orderBy('id', 'desc')
            ->first();

        if ($lastInvoice) {
            $lastNum = substr($lastInvoice->invoice_number, -4);
            $nextNum = str_pad(intval($lastNum) + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNum = '0001';
        }

        return $prefix . $nextNum;
    }
}
