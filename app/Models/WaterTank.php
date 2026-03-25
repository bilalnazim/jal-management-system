<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaterTank extends Model
{
    protected $fillable = [
        'capacity_liters',
        'current_liters',
        'last_refilled_at',
        'created_by',
    ];
}
