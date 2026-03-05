<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingTransaction extends Model
{
    use HasFactory;

    protected $table = 'parking_transactions';

    protected $fillable = [
        'transaction_number',
        'parking_slot_id',
        'customer_name',
        'customer_contact',
        'vehicle_plate',
        'vehicle_type',
        'vehicle_model',
        'check_in',
        'check_out',
        'hours_parked',
        'rate_per_hour',
        'total_amount',
        'payment_status',
        'payment_method',
        'notes',
        'checked_in_by',
        'checked_out_by',
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
    ];

    public function parkingSlot()
    {
        return $this->belongsTo(ParkingSlot::class);
    }

    public function checkedInBy()
    {
        return $this->belongsTo(Staff::class, 'checked_in_by');
    }

    public function checkedOutBy()
    {
        return $this->belongsTo(Staff::class, 'checked_out_by');
    }
}