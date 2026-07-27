@extends('layouts.admin')

@section('title', 'Laporan - NV Coffee POS')

@section('page-title', 'Laporan')

@section('content')
<div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Laporan Penjualan</h2>
            <div class="btn-group">
                <a href="{{ route('admin.reports.export.excel', request()->query()) }}" class="btn btn-success btn-sm">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </a>
                <a href="{{ route('admin.reports.export.pdf', request()->query()) }}" class="btn btn-danger btn-sm">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.reports.index') }}" class="card mb-4">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label text-secondary fw-semibold">Filter Periode</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="filter" id="filter-day" value="day" {{ $filter == 'day' ? 'checked' : '' }}>
                            <label class="btn btn-outline-secondary" for="filter-day">Hari</label>

                            <input type="radio" class="btn-check" name="filter" id="filter-week" value="week" {{ $filter == 'week' ? 'checked' : '' }}>
                            <label class="btn btn-outline-secondary" for="filter-week">Minggu</label>

                            <input type="radio" class="btn-check" name="filter" id="filter-month" value="month" {{ $filter == 'month' ? 'checked' : '' }}>
                            <label class="btn btn-outline-secondary" for="filter-month">Bulan</label>

                            <input type="radio" class="btn-check" name="filter" id="filter-custom" value="custom" {{ $filter == 'custom' ? 'checked' : '' }}>
                            <label class="btn btn-outline-secondary" for="filter-custom">Custom</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label for="start_date" class="form-label text-secondary">Dari</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
                    </div>
                    <div class="col-md-2">
                        <label for="end_date" class="form-label text-secondary">Sampai</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Terapkan
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                            <i class="bi bi-currency-dollar text-success fs-3"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-1 small">Total Penjualan</p>
                            <h5 class="mb-0 fw-bold">Rp {{ number_format($totalSales, 0, ',', '.') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                            <i class="bi bi-receipt text-primary fs-3"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-1 small">Jumlah Order</p>
                            <h5 class="mb-0 fw-bold">{{ $totalOrders }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3">
                            <i class="bi bi-basket text-warning fs-3"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-1 small">Total Item</p>
                            <h5 class="mb-0 fw-bold">{{ $totalItems }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-3">
                        <h5 class="mb-0">Metode Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        @if($paymentMethods->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Metode</th>
                                            <th>Jumlah Transaksi</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($paymentMethods as $method)
                                            <tr>
                                                <td class="fw-semibold text-uppercase">{{ $method->method_label }}</td>
                                                <td>{{ $method->count }}</td>
                                                <td>Rp {{ number_format($method->total, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted text-center py-4 mb-0">Tidak ada data pembayaran.</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-3">
                        <h5 class="mb-0">Menu Terlaris</h5>
                    </div>
                    <div class="card-body">
                        @if($bestSelling->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Menu</th>
                                            <th>Jumlah Terjual</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($bestSelling as $menu)
                                            <tr>
                                                <td class="fw-semibold">{{ $menu->menu_name }}</td>
                                                <td>{{ $menu->total_quantity }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted text-center py-4 mb-0">Tidak ada data menu terlaris.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
        document.querySelectorAll('input[name="filter"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('start_date').disabled = this.value !== 'custom';
                document.getElementById('end_date').disabled = this.value !== 'custom';
            });
        });

        if (document.querySelector('input[name="filter"]:checked').value !== 'custom') {
            document.getElementById('start_date').disabled = true;
            document.getElementById('end_date').disabled = true;
        }
    </script>
@endsection