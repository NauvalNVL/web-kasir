@extends('layouts.admin')

@section('title', 'Admin Dashboard - NV Coffee POS')

@section('page-title', 'Dashboard')

@section('content')
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-2 p-md-3 me-2 me-md-3 flex-shrink-0">
                            <i class="bi bi-cup-hot text-primary fs-4"></i>
                        </div>
                        <div class="text-truncate">
                            <p class="text-muted mb-1 small">Jumlah Menu</p>
                            <h5 class="mb-0 fw-bold">{{ $totalMenus }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-success bg-opacity-10 p-2 p-md-3 me-2 me-md-3 flex-shrink-0">
                            <i class="bi bi-receipt text-success fs-4"></i>
                        </div>
                        <div class="text-truncate">
                            <p class="text-muted mb-1 small">Transaksi Hari Ini</p>
                            <h5 class="mb-0 fw-bold">{{ $todayTransactions }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-warning bg-opacity-10 p-2 p-md-3 me-2 me-md-3 flex-shrink-0">
                            <i class="bi bi-currency-dollar text-warning fs-4"></i>
                        </div>
                        <div class="text-truncate">
                            <p class="text-muted mb-1 small">Pendapatan Hari Ini</p>
                            <h5 class="mb-0 fw-bold">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-info bg-opacity-10 p-2 p-md-3 me-2 me-md-3 flex-shrink-0">
                            <i class="bi bi-calendar-check text-info fs-4"></i>
                        </div>
                        <div class="text-truncate">
                            <p class="text-muted mb-1 small">Pendapatan Bulan Ini</p>
                            <h5 class="mb-0 fw-bold">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-danger bg-opacity-10 p-2 p-md-3 me-2 me-md-3 flex-shrink-0">
                            <i class="bi bi-trophy text-danger fs-4"></i>
                        </div>
                        <div class="text-truncate">
                            <p class="text-muted mb-1 small">Menu Terlaris</p>
                            <h5 class="mb-0 fw-bold text-truncate">{{ $topMenu?->menu_name ?? '-' }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-secondary bg-opacity-10 p-2 p-md-3 me-2 me-md-3 flex-shrink-0">
                            <i class="bi bi-wallet2 text-secondary fs-4"></i>
                        </div>
                        <div class="text-truncate">
                            <p class="text-muted mb-1 small">Metode Pembayaran Terbanyak</p>
                            <h5 class="mb-0 fw-bold text-truncate text-uppercase">{{ $topPaymentMethod?->payment_method ?? '-' }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-3">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <a href="{{ route('admin.menu.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i> Add New Menu
                            </a>
                            <a href="{{ route('admin.users.create') }}" class="btn btn-success">
                                <i class="bi bi-person-plus me-1"></i> Add New User
                            </a>
                            <a href="{{ route('admin.reports.index') }}" class="btn btn-info">
                                <i class="bi bi-file-earmark-text me-1"></i> View Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-3">
                        <h5 class="mb-0">Metode Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="position-relative w-100" style="height: 250px;">
                            <canvas id="paymentMethodChart" class="w-100"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-3">
                        <h5 class="mb-0">5 Menu Terlaris</h5>
                    </div>
                    <div class="card-body">
                        <div class="position-relative w-100" style="height: 250px;">
                            <canvas id="bestSellingMenuChart" class="w-100"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-3">
                        <h5 class="mb-0">Pendapatan Bulan Ini</h5>
                    </div>
                    <div class="card-body">
                        <div class="position-relative w-100" style="height: 200px;">
                            <canvas id="revenueChart" class="w-100"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection

@section('scripts')
<script>
        const paymentMethodLabels = @json($paymentMethodStats->pluck('payment_method'));
        const paymentMethodData = @json($paymentMethodStats->pluck('total'));

        new Chart(document.getElementById('paymentMethodChart'), {
            type: 'doughnut',
            data: {
                labels: paymentMethodLabels,
                datasets: [{
                    data: paymentMethodData,
                    backgroundColor: [
                        '#0d6efd',
                        '#198754',
                        '#ffc107',
                        '#0dcaf0',
                        '#6c757d'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        const bestSellingLabels = @json($bestSellingMenus->pluck('menu_name'));
        const bestSellingData = @json($bestSellingMenus->pluck('total_quantity'));

        new Chart(document.getElementById('bestSellingMenuChart'), {
            type: 'bar',
            data: {
                labels: bestSellingLabels,
                datasets: [{
                    label: 'Jumlah Terjual',
                    data: bestSellingData,
                    backgroundColor: '#0d6efd'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        const revenueLabels = @json($monthlyRevenue->pluck('date'));
        const revenueData = @json($monthlyRevenue->pluck('revenue'));

        new Chart(document.getElementById('revenueChart'), {
            type: 'line',
            data: {
                labels: revenueLabels,
                datasets: [{
                    label: 'Pendapatan',
                    data: revenueData,
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
@endsection
