<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'room_id',
        'guest_name',
        'guest_email',
        'guest_phone',
        'special_requests',
        'check_in',
        'check_out',
        'total_nights',
        'total_price',
        'payment_status',
        'payment_method',
        'snap_token',
        'paid_at',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'total_nights' => 'integer',
        'total_price' => 'integer',
        'paid_at' => 'datetime',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
