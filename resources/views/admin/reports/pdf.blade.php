<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; }
        .meta { margin-bottom: 15px; }
        .meta p { margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f8f9fa; }
        .section-title { font-weight: bold; margin-top: 15px; margin-bottom: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Penjualan</h2>
        <p>NVCoffee POS</p>
    </div>

    <div class="meta">
        <p><strong>Filter:</strong> {{ ucfirst($filter) }}</p>
        <p><strong>Tanggal:</strong> {{ $startDate && $endDate ? $startDate . ' s/d ' . $endDate : now()->format('d/m/Y') }}</p>
    </div>

    <div class="section-title">Ringkasan</div>
    <table>
        <tr><td width="50%"><strong>Total Penjualan</strong></td><td width="50%">Rp {{ number_format($totalSales, 0, ',', '.') }}</td></tr>
        <tr><td><strong>Jumlah Order</strong></td><td>{{ $totalOrders }}</td></tr>
        <tr><td><strong>Total Item</strong></td><td>{{ $totalItems }}</td></tr>
    </table>

    <div class="section-title">Metode Pembayaran</div>
    <table>
        <thead>
            <tr><th>Metode</th><th>Jumlah</th><th>Total</th></tr>
        </thead>
        <tbody>
            @foreach($paymentMethods as $method)
                <tr>
                    <td>{{ $method->method_label }}</td>
                    <td>{{ $method->count }}</td>
                    <td>Rp {{ number_format($method->total, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">Menu Terlaris</div>
    <table>
        <thead>
            <tr><th>Menu</th><th>Jumlah Terjual</th></tr>
        </thead>
        <tbody>
            @foreach($bestSelling as $menu)
                <tr>
                    <td>{{ $menu->menu_name }}</td>
                    <td>{{ $menu->total_quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
