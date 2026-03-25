<?php

namespace App\Http\Controllers\companyAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

use Illuminate\Support\Facades\Auth; // Import Auth Facade
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Staff;

use App\Models\Purchase;
use App\Models\WaterTank;

use App\Models\Sales;

class DashboardCompanyController extends Controller
{



public function index(Request $request)
{
    $userId = Auth::user()->id;

    // Selected year (default current year)
    $selectedYear = $request->year ?? now()->year;

    $currentMonth = now()->month;

    // Monthly totals
    $totalSales = Sales::where('created_by', $userId)
        ->whereMonth('created_at', $currentMonth)
        ->sum('total_amount');

    $totalExpenses = Expense::where('created_by', $userId)
        ->whereMonth('created_at', $currentMonth)
        ->sum('amount');

    $totalPurchases = Purchase::where('created_by', $userId)
        ->whereMonth('created_at', $currentMonth)
        ->sum('cost');

    // ================= DATE RANGE GROUP BY DATE =================
    $dateRanges = [
        'today'     => now()->startOfDay(),
        'thisWeek'  => now()->startOfWeek(),
        'thisMonth' => now()->startOfMonth(),
        'thisYear'  => now()->startOfYear(),
    ];

    $data = [];

    foreach ($dateRanges as $key => $startDate) {

        // ---- UPDATED SALES TOTALS ----
        $salesTotal = Sales::where('created_by', $userId)
            ->whereBetween('created_at', [$startDate, now()])
            ->sum('total_amount');

        $receiveTotal = Sales::where('created_by', $userId)
            ->whereBetween('created_at', [$startDate, now()])
            ->sum('cash_received');

        $dueTotal = Sales::where('created_by', $userId)
            ->whereBetween('created_at', [$startDate, now()])
            ->sum('balance');

        // ---- EXPENSES ----
        $expenses = Expense::where('created_by', $userId)
            ->whereBetween('created_at', [$startDate, now()])
            ->selectRaw('DATE(created_at) as date, SUM(amount) as expense')
            ->groupByRaw('DATE(created_at)')
            ->get();

        // ---- PURCHASES ----
        $purchases = Purchase::where('created_by', $userId)
            ->whereBetween('created_at', [$startDate, now()])
            ->selectRaw('DATE(created_at) as date, SUM(cost) as purchase')
            ->groupByRaw('DATE(created_at)')
            ->get();

        $data[$key] = [
            'sales'    => $salesTotal,
            'receive'  => $receiveTotal,
            'due'      => $dueTotal,
            'expense'  => $expenses->sum('expense'),
            'purchase' => $purchases->sum('purchase'),
        ];

        $data[$key]['profit'] =
            $data[$key]['sales']
            - ($data[$key]['expense'] + $data[$key]['purchase']);
    }

    // ================= YEARLY REPORT GROUP BY MONTH =================

    // ---- SALES ----
    $yearlySalesRaw = Sales::where('created_by', $userId)
        ->whereYear('created_at', $selectedYear)
        ->selectRaw('MONTH(created_at) as month, SUM(total_amount) as total')
        ->groupByRaw('MONTH(created_at)')
        ->pluck('total', 'month')
        ->toArray();

    // ---- PURCHASE ----
    $yearlyPurchaseRaw = Purchase::where('created_by', $userId)
        ->whereYear('created_at', $selectedYear)
        ->selectRaw('MONTH(created_at) as month, SUM(cost) as total')
        ->groupByRaw('MONTH(created_at)')
        ->pluck('total', 'month')
        ->toArray();

    // ---- EXPENSE ----
    $yearlyExpenseRaw = Expense::where('created_by', $userId)
        ->whereYear('created_at', $selectedYear)
        ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
        ->groupByRaw('MONTH(created_at)')
        ->pluck('total', 'month')
        ->toArray();

    // ---- FINAL ARRAYS (Jan → Dec, 12 values) ----
    $yearlySalesData = [];
    $yearlyPurchaseData = [];
    $yearlyExpenseData = [];

    for ($m = 1; $m <= 12; $m++) {
        $yearlySalesData[]    = $yearlySalesRaw[$m]    ?? 0;
        $yearlyPurchaseData[] = $yearlyPurchaseRaw[$m] ?? 0;
        $yearlyExpenseData[]  = $yearlyExpenseRaw[$m]  ?? 0;
    }

    // Years dropdown
    $years = Sales::where('created_by', $userId)
        ->selectRaw('YEAR(created_at) as year')
        ->groupBy('year')
        ->orderBy('year', 'DESC')
        ->pluck('year');

    // Counts
    $customerCount = Customer::where('created_by', $userId)->count();
    $staffCount = Staff::where('created_by', $userId)->count();
    $orderCount = Sales::where('created_by', $userId)->count();
    $delieverOrderCount = Sales::where('created_by', $userId)
        ->where('status', 4)
        ->count();

    // Water tank
    $tank = WaterTank::first();
    $percentage = $tank ? round(($tank->current_liters / $tank->capacity_liters) * 100) : 0;

    return view('companyAdmin.dashboard', [
        'customerCount'        => $customerCount,
        'staffCount'           => $staffCount,
        'orderCount'           => $orderCount,
        'delieverOrderCount'   => $delieverOrderCount,
        'years'                => $years,
        'selectedYear'         => $selectedYear,
        'tank'                 => $tank,
        'percentage'           => $percentage,
        'totalSales'           => $totalSales,
        'totalExpenses'        => $totalExpenses,
        'totalPurchases'       => $totalPurchases,
        'data'                 => $data,
        'yearlySalesData'      => $yearlySalesData,
        'yearlyPurchaseData'   => $yearlyPurchaseData,
        'yearlyExpenseData'    => $yearlyExpenseData,
    ]);
}






}
