<?php


namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RiderLocation;
use App\Models\Sales;

use App\Models\JalCard;

use Illuminate\Support\Facades\Validator;

class JalCardController extends Controller
{
   public function getByCustomer($customer_id)
{
    $cards = JalCard::with('customer:id,name')
        ->where('customer_id', $customer_id)
        ->get();

    if ($cards->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'No record found'
        ], 404);
    }

    return response()->json([
        'status' => true,
        'customer_name' => $cards->first()->customer->name,
        'data' => $cards
    ], 200);
}

}