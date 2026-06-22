@extends('layouts.admin')

@section('content')
    <style>
        .stat-card {
            border: none;
            border-radius: 20px;
            color: white;
            transition: all .3s ease;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .12);
        }

        .stat-card:hover {
            transform: translateY(-6px);
        }

        .gradient-1 {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .gradient-2 {
            background: linear-gradient(135deg, #11998e, #38ef7d);
        }

        .gradient-3 {
            background: linear-gradient(135deg, #fc466b, #3f5efb);
        }

        .gradient-4 {
            background: linear-gradient(135deg, #f7971e, #ffd200);
        }

        .dashboard-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .08);
        }

        .table th {
            background: #f8fafc;
            font-weight: 600;
            white-space: nowrap;
        }

        .table td {
            white-space: nowrap;
        }

        .chart-btn {
            margin-right: 8px;
            border-radius: 20px;
            margin-bottom: 8px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        /* Tablet */
        @media (max-width: 992px) {
            .chart-btn {
                font-size: 13px;
                padding: 6px 12px;
            }

            h3 {
                font-size: 26px;
            }
        }

        /* Mobile */
        @media (max-width: 768px) {
            .container-fluid {
                padding: 12px;
            }

            h3 {
                font-size: 22px;
            }

            .stat-card h2 {
                font-size: 22px;
            }

            .stat-card h6 {
                font-size: 14px;
            }

            .card-header {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 12px;
            }

            .chart-btn {
                font-size: 12px;
                padding: 6px 10px;
            }

            #salesChart {
                height: 280px !important;
            }
        }

        /* Small Mobile */
        @media (max-width: 480px) {
            h3 {
                font-size: 20px;
            }

            .chart-btn {
                width: 100%;
                margin-right: 0;
            }

            .table {
                font-size: 13px;
            }

            .dashboard-card {
                border-radius: 14px;
            }
        }
    </style>

    <div class="container-fluid">
        <h3 class="mb-4 fw-bold">Dashboard Overview</h3>

        <div class="row">
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="card stat-card gradient-1">
                    <div class="card-body text-center py-4">
                        <h6>Total Orders</h6>
                        <h2>{{ $totalOrders }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="card stat-card gradient-2">
                    <div class="card-body text-center py-4">
                        <h6>Products</h6>
                        <h2>{{ $totalProducts }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="card stat-card gradient-3">
                    <div class="card-body text-center py-4">
                        <h6>Categories</h6>
                        <h2>{{ $totalCategories }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="card stat-card gradient-4">
                    <div class="card-body text-center py-4">
                        <h6>Customers</h6>
                        <h2>{{ $totalCustomers }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="card dashboard-card mt-3">
            <div class="card-body py-4">
                <h5>Total Revenue</h5>
                <h2 class="text-success">₹{{ number_format($totalSales, 2) }}</h2>
            </div>
        </div>

        <div class="card dashboard-card mt-4">
            <div class="card-header bg-white fw-bold">
                Latest Orders
            </div>
            <div class="card-body p-0 table-wrapper">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Order No</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestOrders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td>₹{{ number_format($order->final_amount, 2) }}</td>
                                <td><span class="badge bg-primary">{{ ucfirst($order->status) }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-3">No Orders Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card dashboard-card mt-4">
            <div class="card-header bg-white fw-bold">
                Low Stock Products
            </div>
            <div class="card-body p-0 table-wrapper">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockProducts as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->name }}</td>
                                <td>
                                    @if ($product->stock <= 2)
                                        <span class="badge bg-danger">{{ $product->stock }}</span>
                                    @elseif($product->stock <= 5)
                                        <span class="badge bg-warning text-dark">{{ $product->stock }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-3">No Low Stock Products</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card dashboard-card mt-4">
            <div class="card-header bg-white d-flex justify-content-between flex-wrap align-items-center">
                <span class="fw-bold">Sales Analytics</span>

                <div class="mt-2 mt-md-0">
                    <button class="btn btn-sm btn-info chart-btn" onclick="updateChart('week')">This Week</button>
                    <button class="btn btn-sm btn-success chart-btn" onclick="updateChart('weekly')">Weekly</button>
                    <button class="btn btn-sm btn-primary chart-btn" onclick="updateChart('monthly')">Monthly</button>
                    <button class="btn btn-sm btn-dark chart-btn" onclick="updateChart('yearly')">Yearly</button>
                </div>
            </div>

            <div class="card-body">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartData = {
            week: {
                labels: @json($weekLabels),
                data: @json($weekTotals)
            },
            weekly: {
                labels: @json($weeklyLabels),
                data: @json($weeklyTotals)
            },
            monthly: {
                labels: @json($monthlyLabels),
                data: @json($monthlyTotals)
            },
            yearly: {
                labels: @json($yearlyLabels),
                data: @json($yearlyTotals)
            }
        };

        function generateColors(length) {
            const colors = ['#6366f1', '#ec4899', '#10b981', '#f59e0b', '#ef4444', '#06b6d4', '#8b5cf6', '#84cc16'];
            let arr = [];
            for (let i = 0; i < length; i++) arr.push(colors[i % colors.length]);
            return arr;
        }

        const ctx = document.getElementById('salesChart');

        let salesChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData.monthly.labels,
                datasets: [{
                    data: chartData.monthly.data,
                    backgroundColor: generateColors(chartData.monthly.data.length),
                    borderRadius: 12
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        function updateChart(type) {
            salesChart.data.labels = chartData[type].labels;
            salesChart.data.datasets[0].data = chartData[type].data;
            salesChart.data.datasets[0].backgroundColor = generateColors(chartData[type].data.length);
            salesChart.update();
        }
    </script>
@endsection
