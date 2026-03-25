<?php


namespace App\Http\Controllers\companyAdmin;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class ChartController extends Controller
{

    
    // Alternative method if you want to filter by logged-in user
    public function userBarChart()
{
    $userId = auth()->id();
    $year = date('Y');
    $currentMonth = now()->month;

    // Initialize arrays for 12 months
    $months = [];
    $salesData = [];
    $purchasesData = [];
    $expensesData = [];

    for ($i = 1; $i <= 12; $i++) {
        $months[] = date('M', mktime(0, 0, 0, $i, 1));
        $salesData[$i] = 0;
        $purchasesData[$i] = 0;
        $expensesData[$i] = 0;
    }

    // ===== SALES (same logic) =====
    $sales = DB::table('sales')
        ->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(total_amount) as total')
        )
        ->where('created_by', $userId)
        ->whereYear('created_at', $year)
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->get();

    foreach ($sales as $sale) {
        $salesData[$sale->month] = (float) $sale->total;
    }

    // ===== PURCHASES (same logic) =====
    $purchases = DB::table('purchases')
        ->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(cost) as total')
        )
        ->where('created_by', $userId)
        ->whereYear('created_at', $year)
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->get();

    foreach ($purchases as $purchase) {
        $purchasesData[$purchase->month] = (float) $purchase->total;
    }

    // ===== EXPENSES (same logic) =====
    $expenses = DB::table('expense')
        ->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(amount) as total')
        )
        ->where('created_by', $userId)
        ->whereYear('created_at', $year)
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->get();

    foreach ($expenses as $expense) {
        $expensesData[$expense->month] = (float) $expense->total;
    }

    // Convert to indexed arrays (bar chart)
    $salesData = array_values($salesData);
    $purchasesData = array_values($purchasesData);
    $expensesData = array_values($expensesData);

    /* ===============================
       🎯 CURRENT MONTH PIE CHART DATA
       (same fetched data, no new logic)
    ================================ */
    $currentMonthSales = $salesData[$currentMonth - 1] ?? 0;
    $currentMonthPurchases = $purchasesData[$currentMonth - 1] ?? 0;
    $currentMonthExpenses = $expensesData[$currentMonth - 1] ?? 0;

    $pieChartData = [
        'sales' => $currentMonthSales,
        'purchases' => $currentMonthPurchases,
        'expenses' => $currentMonthExpenses,
    ];

    return view(
        'companyAdmin.charts.monthly',
        compact(
            'months',
            'salesData',
            'purchasesData',
            'expensesData',
            'pieChartData',
            'year',
            'currentMonth'
        )
    );
}


 // Alternative method if you want to filter by logged-in user
    public function userPieChart()
    {
        $userId = auth()->id();
        $year = date('Y');
        
        // Get Total Sales for the year for specific user
        $totalSales = DB::table('sales')
            ->where('created_by', $userId)
            ->whereYear('created_at', $year)
            ->sum('total_amount');
        
        // Get Total Purchases for the year for specific user
        $totalPurchases = DB::table('purchases')
            ->where('created_by', $userId)
            ->whereYear('created_at', $year)
            ->sum('cost');
        
        // Get Total Expenses for the year for specific user
        $totalExpenses = DB::table('expense')
            ->where('created_by', $userId)
            ->whereYear('created_at', $year)
            ->sum('amount');
        
        return view('companyAdmin.charts.pie-chart', compact('totalSales', 'totalPurchases', 'totalExpenses', 'year'));
    }

}