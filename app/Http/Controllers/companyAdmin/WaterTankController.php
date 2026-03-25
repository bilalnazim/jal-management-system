<?php

namespace App\Http\Controllers\companyAdmin;

use App\Http\Controllers\Controller;
use App\Models\WaterTank;
use App\Models\WaterRefillLog;
use Illuminate\Http\Request;
use Auth;
use DB;



class WaterTankController extends Controller
{
    public function index()
    {
        $tank = WaterTank::first();
        $percentage = round(($tank->current_liters / $tank->capacity_liters) * 100, 2);
        return view('companyAdmin.water_tank.index', compact('tank', 'percentage'));
    }

    public function refill()
    {
        $tank = WaterTank::first();
        $tank->current_liters = $tank->capacity_liters;
        $tank->last_refilled_at = now();
        $tank->save();

        WaterRefillLog::create([
            'water_tank_id' => $tank->id,
            'refilled_to_liters' => $tank->capacity_liters
        ]);

        return redirect()->route('company-water_tank.index')->with('success', 'Tank refilled successfully');
    }

    public function edit()
    {
        $tank = WaterTank::first();
        return view('companyAdmin.water_tank.edit', compact('tank'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'capacity_liters' => 'required|integer|min:1',
            'current_liters' => 'required|integer|min:0'
        ]);

        $tank = WaterTank::first();
        $tank->capacity_liters = $request->capacity_liters;
        $tank->current_liters = $request->current_liters;
        $tank->save();

        return redirect()->route('company-water_tank.index')->with('success', 'Tank capacity updated successfully');
    }
}


