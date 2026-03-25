<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaterRefillLog extends Model
{
    protected $fillable = [
        'water_tank_id',
        'refilled_to_liters'
    ];
}

