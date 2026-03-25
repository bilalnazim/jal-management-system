<?php

namespace App\Http\Controllers\companyAdmin;

use App\Http\Controllers\Controller;
use App\Models\WaterTank;

use Illuminate\Http\Request;
use App\Models\WaterAdjustment;
use App\Models\WaterTank;
use App\Models\WaterRefillLog;
use Illuminate\Http\Request;
use Auth;
use DB;



class WaterAdjustmentController extends Controller
{
    public function index()
    {
        $adjustments = WaterAdjustment::latest()->paginate(20);
        return view('adjustments.index', compact('adjustments'));
    }

    public function create()
    {
        $tank = WaterTank::first();
        return view('adjustments.create', compact('tank'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'adjustment_liters' => 'required|integer',
            'reason' => 'nullable|string'
        ]);

        $tank = WaterTank::first();
        $tank->current_liters += $request->adjustment_liters;
        if($tank->current_liters < 0) $tank->current_liters = 0;
        $tank->save();

        WaterAdjustment::create([
            'water_tank_id' => $tank->id,
            'adjustment_liters' => $request->adjustment_liters,
            'reason' => $request->reason
        ]);

        return redirect()->route('adjustments.index')->with('success', 'Adjustment saved successfully');
    }

    public function edit(WaterAdjustment $adjustment)
    {
        return view('adjustments.edit', compact('adjustment'));
    }

    public function update(Request $request, WaterAdjustment $adjustment)
    {
        $request->validate([
            'adjustment_liters' => 'required|integer',
            'reason' => 'nullable|string'
        ]);

        $adjustment->update($request->only('adjustment_liters', 'reason'));
        return redirect()->route('adjustments.index')->with('success', 'Adjustment updated successfully');
    }

    public function destroy(WaterAdjustment $adjustment)
    {
        $adjustment->delete();
        return redirect()->route('adjustments.index')->with('success', 'Adjustment deleted successfully');
    }
}



