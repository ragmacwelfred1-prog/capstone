<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;  // ✅ I-IMPORT ITO

class FuelSale extends Model
{
    use HasFactory;

    protected $table = 'fuel_sales';

    protected $fillable = [
        'invoice_number',
        'fuel_type_id',
        'liters',
        'price_per_liter',
        'total_amount',
        'payment_method',
        'staff_id',
    ];

    /**
     * Get the staff that recorded the sale.
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * Get the fuel type of this sale.
     */
    public function fuelType(): BelongsTo  
    {
        return $this->belongsTo(FuelType::class);  // ✅ Ngayon recognized na
    }
}