<?php

namespace App\Http\Controllers\companyAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Zone;
use App\Models\Items;
use App\Models\Sales;
use App\Models\Staff;
use App\Services\FirebaseService;
use GuzzleHttp\Client;
use Carbon\Carbon;
use Auth;
use DB;


class SalesController extends Controller
{
  public function index(Request $request)
{
    $staffs = Staff::where('created_by', Auth::user()->id)->get();

   $query = Sales::leftJoin('customers', 'customers.id', '=', 'sales.customer_id')
    ->leftJoin('zone', 'zone.id', '=', 'customers.zone_id')
    ->select(
        'sales.*',
        'customers.name as customer_name',
        'customers.phone_number as phone_number',
        'customers.address as address',
        'zone.name as zone'
    )
    ->where('sales.created_by', Auth::user()->id);

if ($request->filled('from_date')) {
    $query->whereDate('sales.created_at', '>=', $request->from_date);
}

if ($request->filled('to_date')) {
    $query->whereDate('sales.created_at', '<=', $request->to_date);
}

if ($request->has('status') && $request->status !== '') {
    $query->where('sales.status', $request->status);
}

$sales = $query->orderBy('sales.created_at', 'DESC')
               ->paginate(10)
               ->appends($request->all());


    // ✅ Correct status filter that supports status = 0
    // Use has() + explicit check for empty string so "0" works.
    if ($request->has('status') && $request->status !== null && $request->status !== '') {
        // If your statuses are stored as integers, cast to int to be safe:
        $status = is_numeric($request->status) ? (int) $request->status : $request->status;
        $query->where('sales.status', $status);
    }

    // Order by latest (unchanged)
    $query->orderBy('sales.created_at', 'DESC');

    // Paginate and preserve filters in links
    $sales = $query->paginate(10)->appends($request->all());

    return view('companyAdmin.sales.index', compact('sales', 'staffs'));
}



    
    public function show($id)
    {
        $sale = Sales::join('customers', 'customers.id', '=', 'sales.customer_id')
            ->join('zone', 'zone.id', '=', 'customers.zone_id')
            ->select(
                'sales.*',
                'customers.name as customer_name',
                'customers.phone_number as phone_number',
                'customers.address as address',
                'zone.name as zone'
            )
            ->where('sales.id', $id)
            ->firstOrFail();
    
        return view('companyAdmin.sales.show', compact('sale'));
    }
    
    public function printInvoice ($id)
    {
        $sale = Sales::join('customers', 'customers.id', '=', 'sales.customer_id')
            ->join('zone', 'zone.id', '=', 'customers.zone_id')
            ->select(
                'sales.*',
                'customers.name as customer_name',
                'customers.phone_number as phone_number',
                'customers.address as address',
                'zone.name as zone'
            )
            ->where('sales.id', $id)
            ->firstOrFail();
    
        return view('companyAdmin.sales.invoice', compact('sale'));
    }

    
    public function getLatestOrders()
    {
        $latestOrder = Sales::latest()->where('created_by', Auth::user()->id)->first();
        return response()->json($latestOrder);
    }
    
    public function updateStatus(Request $request, $id)
    {
        
        // dd($request->all()); 
        
        $sale = Sales::find($id);
        $sale->update([
            'status' => 1,
            'staff_id' => $request->staff_id,
            'assigned_at' => Carbon::now('Asia/Karachi')
        ]);
        
        
        return redirect()->route('company-sale.index')->with('success', 'Staff Assigned Successfully!');
    }


    
 
    public function create()
    {
        $userId = Auth::id();
        $customers = Customer::where('created_by', $userId)->get();
        $items = Items::where('created_by', $userId)->get();
        return view('companyAdmin.sales.create',compact('customers','items'));
     }
  
    public function store(Request $request)
    {
     
        
        // Validate request
    $request->validate([
        'cash_received' => 'required|numeric|lte:total_amount',
        'balance'       => 'required|numeric|min:0',
    ], [
        'cash_received.required' => 'Please enter cash received.',
        'cash_received.lte'      => 'Cash received cannot be greater than Total Amount.',
        'balance.required'       => 'Balance is required.',
    ]);

        

        $item_id = $request->item_id;
        $buying_qty = $request->buying_qty;
        $unit_price = $request->unit_price;
        $buying_price = $request->buying_price;
                $bottles = $request->bottles;

        
        $buying_qty = array_map(function ($qty) {
            return !empty($qty) ? $qty : 1;
         }, $buying_qty);
    
    
        Sales::create([
            'customer_id' => $request->customer_id,
                'coupon_code' => $request->code, // ✅ fixed

            'item_id' => implode(', ', $item_id),
            'buying_qty' => (!empty($buying_qty) ? implode(', ', $buying_qty) : '1'),
            'unit_price' => implode(', ', $unit_price),
            'buying_price' => implode(', ', $buying_price),
            'bottles' => implode(', ', $bottles),

            
            // 'bottles' => $request->bottles ? $request->bottles : 0,
            'bottle_recieved' => 0,
            'payment' => $request->payment,
            'total_amount' => $request->total_amount,
            'cash_collected' => $request->cash_collected,
            'cash_received' => $request->cash_received ? $request->cash_received : 0,
            'balance' => $request->balance ? $request->balance : $request->total_amount,
            'bank_account' => $request->bank_account,
            'transaction_id' => $request->transaction_id,
            'transaction_date' => $request->transaction_date,
            'receive_amount' => $request->receive_amount,
            'note' => $request->note,
            'created_by' => Auth::user()->id,
            'status' => 0,
            'refrel_code' => Auth::user()->refrel_code,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('company-sale.index')->with('success', 'Sale Added Successfully!');
    }

    
 
    
    public function update(Request $request, $id) 
    {  
        $item = Items::find($id);
        $item->update([
            'name' => $request->name,
            'item_type' => $request->item_type,
            'sale_price' => $request->sale_price,
            'purchase_price' => $request->purchase_price,
            'tax' => $request->tax,
            'opening_stock' => $request->opening_stock,
            'opening_stock_purschase_price' => $request->opening_stock_purschase_price,
            'barcode_no' => $request->barcode_no,
            // 'price_inculdes_tax' => $request->price_inculdes_tax,
            'created_by' => Auth::user()->id,
            
        ]);

        return redirect()->route('company-item.index')->with('success', 'Vendor Updated Successfully!');

       
    }
    
      
    public function edit($id)
    {  
        $customers = Customer::all();
        $sale = Sales::find($id);
       
        return view('companyAdmin.sales.edit', compact('sale','customers'));
    }
    
        public function delete($id)
    {
        $sales = Sales::findOrFail($id); 
        $sales->delete();
        return redirect()->route('company-sale.index')->with('success', 'Sale Deleted Successfully!');
    }
    

// public function statusChange(Request $request, $id)
// {
//     // Step 1: Find the sale record or fail if it doesn't exist
//     $sale = Sales::findOrFail($id);

//     // Step 2: Update the sale record
//     $sale->status = 1; // Update the status
//     $sale->staff_id = $request->staff_id; // Update the staff ID

//     // Step 3: Set assigned_at to the current timestamp only if it's not already set
//     if (!$sale->assigned_at) {
//         $sale->assigned_at = Carbon::now('Asia/Karachi'); // Set the timestamp
//     }

//     // Step 4: Save the updated record
//     $sale->save();

//     // Step 5: Redirect or return a response
//     return redirect()->route('company-sale.index')->with('success', 'Status updated successfully.');
// }


public function statusChange(Request $request, $id)
{
    // Step 1: Find the sale record
    $sale = Sales::findOrFail($id);

    // Step 2: Update the sale record
    $sale->status = 1; 
    $sale->staff_id = $request->staff_id; 

    if (!$sale->assigned_at) {
        $sale->assigned_at = Carbon::now('Asia/Karachi');
    }

    $sale->save();

    // Step 3: Send Notification
    $staff = Staff::find($request->staff_id);

    if ($staff && $staff->fcm_token) {
        try {
            $accessToken = FirebaseService::getAccessToken();
            $client = new Client();

            $projectId = env('FIREBASE_PROJECT_ID');
            $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

            // Agar table me 'order_no' hai toh use karna, warna id use karna
            $orderNumber = $sale->order_no ?? $sale->id;

            $body = [
                "message" => [
                    "token" => $staff->fcm_token,
                    "notification" => [
                        "title" => "Order Assigned",
                        "body"  => "Order #{$orderNumber} assigned to you",
                    ],
                    "data" => [
                        "order_id" => (string) $sale->id,
                        "click_action" => "FLUTTER_NOTIFICATION_CLICK"
                    ]
                ]
            ];

            $client->post($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type'  => 'application/json',
                ],
                'json' => $body,
            ]);
        } catch (\Exception $e) {
            \Log::error("FCM Notification failed: " . $e->getMessage());
        }
    }

    // Step 4: Redirect
    return redirect()->route('company-sale.index')->with('success', 'Status updated & staff notified.');
} 


}
