<?php

namespace App\Http\Controllers\API;

use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use App\Models\Zone;


class ZoneController extends Controller
{
    
    
    public function getZonesByRefrelCode(Request $request)
{
    // Validate input
    if (!$request->has('refrel_code')) {
        return response()->json([
            'message' => 'refrel_code is required',
            'data' => []
        ], 400);
    }

    $refrelCode = $request->refrel_code;

    // Step 1: Find user by refrel_code
    $user = User::where('refrel_code', $refrelCode)->first();

    if (!$user) {
        return response()->json([
            'message' => 'User not found for given refrel_code',
            'data' => []
        ], 404);
    }

    // Step 2: Get zones created by this user
    $zones = Zone::where('created_by', $user->id)->get();

    if ($zones->isEmpty()) {
        return response()->json([
            'message' => 'No zones found for this user',
            'data' => []
        ], 200);
    }

    return response()->json([
        'message' => 'Zones retrieved successfully',
        'data' => $zones
    ], 200);
}

}