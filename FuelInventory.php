<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuelInventory extends Model
{
    use HasFactory;

    protected $table = 'fuel_inventory';

    protected $fillable = [
        'fuel_type_id',
        'quantity',
        'type',
        'price',
        'total',
        'notes',
        'created_by',
    ];

    public function fuelType()
    {
        return $this->belongsTo(FuelType::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(Staff::class, 'created_by');
    }
}