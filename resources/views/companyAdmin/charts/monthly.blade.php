<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Sales, Purchases & Expenses Chart</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .chart-container {
            position: relative;
            height: 500px;
        }
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .stat-card {
            padding: 20px;
            border-radius: 8px;
            color: white;
            text-align: center;
        }
        .stat-card h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .stat-card p {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .sales-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .purchases-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .expenses-card {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Monthly Report - {{ $year }}</h1>
        
        <div class="chart-container">
            <canvas id="monthlyChart"></canvas>
        </div>
        
        
            <div class="chart-container" style="height:400px;margin-top:40px;">
    <canvas id="pieChart"></canvas>
</div>

        
        <div class="stats-container">
            <div class="stat-card sales-card">
                <h3>Total Sales</h3>
                <p>${{ number_format(array_sum($salesData), 2) }}</p>
            </div>
            <div class="stat-card purchases-card">
                <h3>Total Purchases</h3>
                <p>${{ number_format(array_sum($purchasesData), 2) }}</p>
            </div>
            <div class="stat-card expenses-card">
                <h3>Total Expenses</h3>
                <p>${{ number_format(array_sum($expensesData), 2) }}</p>
            </div>
        </div>
    </div>

    <script>
        // Chart data from Laravel
        const months = @json($months);
        const salesData = @json($salesData);
        const purchasesData = @json($purchasesData);
        const expensesData = @json($expensesData);

        // Create the chart
        const ctx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Sales',
                        data: salesData,
                        backgroundColor: 'rgba(102, 126, 234, 0.8)',
                        borderColor: 'rgba(102, 126, 234, 1)',
                        borderWidth: 1,
                        borderRadius: 5,
                    },
                    {
                        label: 'Purchases',
                        data: purchasesData,
                        backgroundColor: 'rgba(245, 87, 108, 0.8)',
                        borderColor: 'rgba(245, 87, 108, 1)',
                        borderWidth: 1,
                        borderRadius: 5,
                    },
                    {
                        label: 'Expenses',
                        data: expensesData,
                        backgroundColor: 'rgba(79, 172, 254, 0.8)',
                        borderColor: 'rgba(79, 172, 254, 1)',
                        borderWidth: 1,
                        borderRadius: 5,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            padding: 20,
                            font: {
                                size: 14
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Monthly Sales, Purchases & Expenses Comparison',
                        font: {
                            size: 18
                        },
                        padding: {
                            bottom: 20
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += '$' + context.parsed.y.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toFixed(0).replace(/\d(?=(\d{3})+$)/g, '$&,');
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    </script>
    
<script>
    const months = @json($months);
    const salesData = @json($salesData);
    const purchasesData = @json($purchasesData);
    const expensesData = @json($expensesData);

    // IMPORTANT: pie chart data
    const pieChartData = @json($pieChartData);
</script>

<script>
    const ctx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: { /* ... */ }
    });
</script>

<script>
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: ['Sales', 'Purchases', 'Expenses'],
            datasets: [{
                data: [
                    pieChartData.sales,
                    pieChartData.purchases,
                    pieChartData.expenses
                ],
                backgroundColor: ['#4CAF50', '#FF9800', '#F44336'],
                borderWidth: 1
            }]
        }
    });
</script>

</body>
</html>