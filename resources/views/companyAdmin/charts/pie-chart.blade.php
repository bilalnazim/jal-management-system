<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales, Purchases & Expenses Pie Chart</title>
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
        .chart-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            align-items: center;
            margin-bottom: 30px;
        }
        .chart-container {
            position: relative;
            height: 400px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .stats-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .stat-card {
            padding: 25px;
            border-radius: 8px;
            color: white;
            text-align: center;
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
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
        .stat-card .percentage {
            margin-top: 5px;
            font-size: 14px;
            opacity: 0.8;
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
        .total-section {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border-radius: 10px;
            margin-top: 30px;
        }
        .total-section h2 {
            margin: 0 0 10px 0;
            font-size: 20px;
            opacity: 0.9;
        }
        .total-section p {
            margin: 0;
            font-size: 36px;
            font-weight: bold;
        }
        @media (max-width: 768px) {
            .chart-wrapper {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Financial Overview - {{ $year }}</h1>
        
        <div class="chart-wrapper">
            <div class="chart-container">
                <canvas id="pieChart"></canvas>
            </div>

            <div class="stats-container">
                <div class="stat-card sales-card">
                    <h3>Total Sales</h3>
                    <p>${{ number_format($totalSales, 2) }}</p>
                    <div class="percentage" id="salesPercentage"></div>
                </div>
                <div class="stat-card purchases-card">
                    <h3>Total Purchases</h3>
                    <p>${{ number_format($totalPurchases, 2) }}</p>
                    <div class="percentage" id="purchasesPercentage"></div>
                </div>
                <div class="stat-card expenses-card">
                    <h3>Total Expenses</h3>
                    <p>${{ number_format($totalExpenses, 2) }}</p>
                    <div class="percentage" id="expensesPercentage"></div>
                </div>
            </div>
        </div>

        <div class="total-section">
            <h2>Grand Total</h2>
            <p>${{ number_format($totalSales + $totalPurchases + $totalExpenses, 2) }}</p>
        </div>
    </div>

    <script>
        // Chart data from Laravel
        const totalSales = {{ $totalSales }};
        const totalPurchases = {{ $totalPurchases }};
        const totalExpenses = {{ $totalExpenses }};
        
        // Calculate total
        const grandTotal = totalSales + totalPurchases + totalExpenses;
        
        // Calculate percentages
        const salesPercentage = grandTotal > 0 ? ((totalSales / grandTotal) * 100).toFixed(1) : 0;
        const purchasesPercentage = grandTotal > 0 ? ((totalPurchases / grandTotal) * 100).toFixed(1) : 0;
        const expensesPercentage = grandTotal > 0 ? ((totalExpenses / grandTotal) * 100).toFixed(1) : 0;
        
        // Update percentage displays
        document.getElementById('salesPercentage').textContent = salesPercentage + '% of total';
        document.getElementById('purchasesPercentage').textContent = purchasesPercentage + '% of total';
        document.getElementById('expensesPercentage').textContent = expensesPercentage + '% of total';

        // Create the pie chart
        const ctx = document.getElementById('pieChart').getContext('2d');
        const pieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Sales', 'Purchases', 'Expenses'],
                datasets: [{
                    label: 'Amount',
                    data: [totalSales, totalPurchases, totalExpenses],
                    backgroundColor: [
                        'rgba(102, 126, 234, 0.8)',
                        'rgba(245, 87, 108, 0.8)',
                        'rgba(79, 172, 254, 0.8)'
                    ],
                    borderColor: [
                        'rgba(102, 126, 234, 1)',
                        'rgba(245, 87, 108, 1)',
                        'rgba(79, 172, 254, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            font: {
                                size: 14
                            },
                            generateLabels: function(chart) {
                                const data = chart.data;
                                if (data.labels.length && data.datasets.length) {
                                    return data.labels.map((label, i) => {
                                        const value = data.datasets[0].data[i];
                                        const percentage = grandTotal > 0 ? ((value / grandTotal) * 100).toFixed(1) : 0;
                                        return {
                                            text: `${label}: $${value.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,')} (${percentage}%)`,
                                            fillStyle: data.datasets[0].backgroundColor[i],
                                            strokeStyle: data.datasets[0].borderColor[i],
                                            lineWidth: data.datasets[0].borderWidth,
                                            hidden: false,
                                            index: i
                                        };
                                    });
                                }
                                return [];
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Financial Distribution',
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
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                const value = context.parsed;
                                const percentage = grandTotal > 0 ? ((value / grandTotal) * 100).toFixed(1) : 0;
                                label += '$' + value.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                                label += ' (' + percentage + '%)';
                                return label;
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>