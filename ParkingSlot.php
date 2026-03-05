<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingSlot extends Model
{
    use HasFactory;

    protected $table = 'parking_slots';

    protected $fillable = [
        'slot_number',
        'section',
        'status',
        'vehicle_plate',
        'vehicle_type',
        'current_customer_id',
        'occupied_at',
        'estimated_exit',
    ];

    protected $casts = [
        'occupied_at' => 'datetime',
        'estimated_exit' => 'datetime',
    ];

    public function currentCustomer()
    {
        return $this->belongsTo(Customer::class, 'current_customer_id');
    }

    public function transactions()
    {
        return $this->hasMany(ParkingTransaction::class);
    }

    public function customer()
    {
        return $this->hasOne(Customer::class, 'parking_slot_id');
    }
}