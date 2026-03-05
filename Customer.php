<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customers';

    protected $fillable = [
        'name',
        'address',
        'phone',
        'vehicle_plate',
        'vehicle_model',
        'vehicle_type',
        'vehicle_color',
        'check_in_date',
        'check_in_time',
        'expected_checkout_date',
        'check_out_date',
        'check_out_time',
        'prepared_by',
        'confirmed_by',
        'parking_slot_id',
        'status',
        'notification_sent',
        'nights_stayed',
        'total_amount',
    ];

    protected $casts = [
        'notification_sent' => 'boolean',
        'check_in_date' => 'date',
        'check_out_date' => 'date',
        'expected_checkout_date' => 'date',
    ];

    /**
     * Get the parking slot assigned to this customer.
     */
    public function parkingSlot()
    {
        return $this->belongsTo(ParkingSlot::class, 'parking_slot_id');
    }

    /**
     * Calculate number of nights stayed (₱250 per night)
     */
    public function calculateNightsStayed()
    {
        if (!$this->check_out_date) {
            return null;
        }
        
        $checkIn = \Carbon\Carbon::parse($this->check_in_date);
        $checkOut = \Carbon\Carbon::parse($this->check_out_date);
        
        // Calculate difference in days (nights)
        return $checkIn->diffInDays($checkOut);
    }

    /**
     * Calculate total amount (₱250 × nights)
     */
    public function calculateTotalAmount()
    {
        $nights = $this->calculateNightsStayed();
        
        if (!$nights) {
            return null;
        }
        
        return $nights * 250; // ₱250 per night
    }

    /**
     * Get formatted total amount
     */
    public function getFormattedTotalAttribute()
    {
        return '₱' . number_format($this->total_amount ?? 0, 2);
    }

    /**
     * Get parking duration text
     */
    public function getDurationTextAttribute()
    {
        $nights = $this->nights_stayed ?? $this->calculateNightsStayed();
        
        if (!$nights) {
            return 'Not checked out';
        }
        
        return $nights . ' night' . ($nights > 1 ? 's' : '');
    }

    /**
     * Check if customer is currently parked.
     */
    public function getIsParkedAttribute()
    {
        return is_null($this->check_out_date);
    }
}