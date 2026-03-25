<?php

namespace App\Http\Controllers\companyAdmin;

use App\Http\Controllers\Controller;
use App\Models\WaterTank;
use App\Models\WaterRefillLog;
use Auth;
use DB;





class WaterRefillLogController extends Controller
{
    public function index()
    {
        $logs = WaterRefillLog::latest()->paginate(20);
        return view('companyAdmin.refill_logs.index', compact('logs'));
    }

    public function show(WaterRefillLog $refillLog)
    {
        return view('companyAdmin.refill_logs.show', compact('refillLog'));
    }
}



