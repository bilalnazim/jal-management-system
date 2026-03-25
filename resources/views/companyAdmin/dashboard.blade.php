@extends('companyAdmin.layouts.master')
@section('page-title')
    Dashboard
@endsection
@section('main-content')
    <div class="container-fluid">
        
        <!-- Chart Row -->
       
       
     <div class="row gx-4">

 <div class="col-md-10"> 
 <div class="card h-100 mt-2">
    <div class="card-header">
        <ul class="nav nav-tabs" id="filterTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="today-tab" data-bs-toggle="tab" href="#today" role="tab" aria-controls="today" aria-selected="true">Today</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="this-week-tab" data-bs-toggle="tab" href="#thisWeek" role="tab" aria-controls="thisWeek" aria-selected="false">This Week</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="this-month-tab" data-bs-toggle="tab" href="#thisMonth" role="tab" aria-controls="thisMonth" aria-selected="false">This Month</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="this-year-tab" data-bs-toggle="tab" href="#thisYear" role="tab" aria-controls="thisYear" aria-selected="false">This Year</a>
            </li>
        </ul>
    </div>
<div class="card-body">
    <div class="tab-content" id="filterTabsContent">

        {{-- ================= TODAY ================= --}}
        <div class="tab-pane fade show active" id="today">
            <div class="row row-cols-lg-7 row-cols-md-4 row-cols-sm-2 g-3">

                @foreach (['sales','receive','due','expense','purchase','profit'] as $key)
                    <div class="col">
                        <div class="card shadow-sm h-100 border border-success">
                            <div class="card-body text-center d-flex flex-column justify-content-center">
                                <h6 class="text-primary mb-2" style="font-size: 15px;">{{ ucfirst($key) }}</h6>
                                <h5 class="counter text-primary mb-0">
                                    {{ $data['today'][$key] }}
                                </h5>
                            </div>
                        </div>
                    </div>
                @endforeach





            </div>
        </div>

        {{-- ================= THIS WEEK ================= --}}
        <div class="tab-pane fade" id="thisWeek">
            <div class="row row-cols-lg-7 row-cols-md-4 row-cols-sm-2 g-3">

                @foreach (['sales','receive','due','expense','purchase','profit'] as $key)
                    <div class="col">
                        <div class="card shadow-sm h-100 border border-success">
                            <div class="card-body text-center d-flex flex-column justify-content-center">
                                <h6 class="text-primary mb-2" style="font-size: 15px;">{{ ucfirst($key) }}</h6>
                                <h5 class="counter text-primary mb-0">
                                    {{ $data['thisWeek'][$key] }}
                                </h5>
                            </div>
                        </div>
                    </div>
                @endforeach

              

            </div>
        </div>

        {{-- ================= THIS MONTH ================= --}}
        <div class="tab-pane fade" id="thisMonth">
            <div class="row row-cols-lg-7 row-cols-md-4 row-cols-sm-2 g-3">

                @foreach (['sales','receive','due','expense','purchase','profit'] as $key)
                    <div class="col">
                        <div class="card shadow-sm h-100 border border-success">
                            <div class="card-body text-center d-flex flex-column justify-content-center">
                                <h6 class="text-primary mb-2" style="font-size: 15px;" >{{ ucfirst($key) }}</h6>
                                <h5 class="counter text-primary mb-0">
                                    {{ $data['thisMonth'][$key] }}
                                </h5>
                            </div>
                        </div>
                    </div>
                @endforeach

            

            </div>
        </div>

        {{-- ================= THIS YEAR ================= --}}
        <div class="tab-pane fade" id="thisYear">
            <div class="row row-cols-lg-7 row-cols-md-4 row-cols-sm-2 g-3">

                @foreach (['sales','receive','due','expense','purchase','profit'] as $key)
                    <div class="col">
                        <div class="card shadow-sm h-100 border border-success">
                            <div class="card-body text-center d-flex flex-column justify-content-center">
                                <h6 class="text-primary mb-2" style="font-size: 15px;">{{ ucfirst($key) }}</h6>
                                <h5 class="counter text-primary mb-0">
                                    {{ $data['thisYear'][$key] }}
                                </h5>
                            </div>
                        </div>
                    </div>
                @endforeach

            

            </div>
        </div>

    </div>
</div>





</div>
</div>

<div class="col-md-2">
    <div class="card shadow-sm h-100 mt-2">
        <div class="card-header text-center bg-primary text-white py-1">
            Water Tank
        </div>

        <div class="card-body text-center p-2 d-flex flex-column justify-content-center">
            @php
                $current  = $tank->current_liters ?? 0;
                $capacity = $tank->capacity_liters ?? 1;

                // calculate percentage
                $percentage = round(($current / $capacity) * 100);

                // clamp between 0–100
                $percentage = max(0, min(100, $percentage));

                // correct mapping for gif names (1.gif = 100%)
                $gifIndex = 101 - $percentage;

                // if percentage = 0, show 100.gif (1%)
                if ($gifIndex < 1) {
                    $gifIndex = 100;
                }
            @endphp

            <img src="{{ asset('images/water_tank/' . $gifIndex . '.gif') }}"
                 class="img-fluid mx-auto"
                 style="max-height: 90px;"
                 alt="Water Tank Level">

            <small class="text-muted">
                {{ number_format($current) }} /
                {{ number_format($capacity) }} L
            </small>
        </div>
    </div>
</div>



       </div>
       
       

<div class="card-group mt-5" >
            <!-- Customers Card -->
            <div class="card mx-1">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex no-block align-items-center">
                                <div>
                                    <h3><i class="fa fa-users text-primary"></i></h3>
                                    <p class="text-muted">Customers</p>
                                </div>
                                <div class="ml-auto">
                                    <h2 class="counter text-primary">{{ $customerCount }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="progress">
                                <div class="progress-bar bg-cyan" role="progressbar" style="width: {{ $customerCount > 100 ? 100 : $customerCount }}%; height: 15px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Staff Card -->
            <div class="card mx-1">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex no-block align-items-center">
                                <div>
                                    <h3><i class="fa fa-user"></i></h3>
                                    <p class="text-muted">Staff</p>
                                </div>
                                <div class="ml-auto">
                                    <h2 class="counter text-dark">{{ $staffCount }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="progress">
                                <div class="progress-bar bg-dark" role="progressbar" style="width: {{ $staffCount > 100 ? 100 : $staffCount }}%; height: 15px;" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Orders Card -->
            <div class="card mx-1">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex no-block align-items-center">
                                <div>
                                    <h3><i class="fa fa-cart-plus text-purple"></i></h3>
                                    <p class="text-muted">Orders</p>
                                </div>
                                <div class="ml-auto">
                                    <h2 class="counter text-purple">{{ $orderCount }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="progress">
                                <div class="progress-bar bg-purple" role="progressbar" style="width: {{ $orderCount > 100 ? 100 : $orderCount }}%; height: 15px;" aria-valuenow="{{ $orderCount }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Delivered Orders Card -->
            <div class="card mx-1">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex no-block align-items-center">
                                <div>
                                    <h3><i class="fa fa-truck text-success"></i></h3>
                                    <p class="text-muted">Delivered Orders</p>
                                </div>
                                <div class="ml-auto">
                                    <h2 class="counter text-success">{{ $delieverOrderCount }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="progress">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $delieverOrderCount > 100 ? 100 : $delieverOrderCount }}%; height: 15px;" aria-valuenow="{{ $delieverOrderCount }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>















<div class="row gx-4">

    <!-- CARD 1 : YEARLY BAR CHART -->
    <div class="col-md-8">
        <div class="card h-100 mt-3">
            <div class="card-header text-center text-white" style="background-color:#00D1D1;">
                <strong>Yearly Bar Chart</strong>
            </div>

            <div class="card-body">
                <div class="mb-3" style="max-width:200px;">
                    <select id="yearSelect" class="form-control">
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ $year == $selectedYear ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <canvas id="yearlyReportChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <!-- CARD 2 : MONTHLY PIE CHART -->
    <div class="col-md-4">
        <div class="card h-100 mt-3">
            <div class="card-header text-center text-white" style="background-color:#00D1D1;">
                <strong>Monthly Pie Chart</strong>
            </div>
 
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="monthlyPieChart"
                        style="max-width: 280px; max-height: 280px;">
                </canvas>
            </div>
        </div>
    </div>

</div>




<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script>
    document.getElementById('yearSelect').addEventListener('change', function () {
        window.location.href = "?year=" + this.value;
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('monthlyPieChart').getContext('2d');
        const data = {
            labels: ['Sales', 'Expenses', 'Purchases'],
            datasets: [{
                data: [{{ $totalSales }}, {{ $totalExpenses }}, {{ $totalPurchases }}],
                backgroundColor: ['#00D1D1', '#3C4142', '#77DD77'],
            }]
        };

        new Chart(ctx, {
            type: 'pie',
            data: data,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                },
            },
        });
    });
</script>

     
<script>
    var salesData = @json($yearlySalesData);
    var purchaseData = @json($yearlyPurchaseData);
    var expenseData = @json($yearlyExpenseData);


    var ctx = document.getElementById('yearlyReportChart').getContext('2d');

    var yearlyReportChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ],
            datasets: [
                {
                    label: 'Sales',
                    data: salesData,
                    backgroundColor: '#00D1D1'
                },
                {
                    label: 'Purchases',
                    data: purchaseData,
                    backgroundColor: '#77DD77'
                },
                {
                    label: 'Expenses',
                    data: expenseData,
                    backgroundColor: '#3C4142'
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>


       
@endsection
<style>
    .transparent-card {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }
</style>

<style>
    .box {
        background-color: #f8f9fa;
        border: 1px solid #ddd;
        border-radius: 5px;
        height: 100px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .nav-tabs .nav-link {
        font-weight: bold;
    }
</style>


