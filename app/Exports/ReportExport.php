<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    public function __construct(private array $data) {}

    public function collection()
    {
        $filter = $this->data['filter'];
        $startDate = $this->data['startDate'];
        $endDate = $this->data['endDate'];
        $totalSales = $this->data['totalSales'];
        $totalOrders = $this->data['totalOrders'];
        $totalItems = $this->data['totalItems'];
        $paymentMethods = $this->data['paymentMethods'];
        $bestSelling = $this->data['bestSelling'];

        return collect([
            ['Laporan Penjualan'],
            ['Filter', ucfirst($filter)],
            ['Tanggal', $startDate && $endDate ? "$startDate s/d $endDate" : now()->format('d/m/Y')],
            [],
            ['Total Penjualan', 'Rp ' . number_format($totalSales, 0, ',', '.')],
            ['Jumlah Order', $totalOrders],
            ['Total Item', $totalItems],
            [],
            ['Metode Pembayaran'],
            ['Metode', 'Jumlah', 'Total'],
            ...$paymentMethods->map(fn($p) => [$p->method_label, $p->count, 'Rp ' . number_format($p->total, 0, ',', '.')])->toArray(),
            [],
            ['Menu Terlaris'],
            ['Menu', 'Jumlah Terjual'],
            ...$bestSelling->map(fn($b) => [$b->menu_name, $b->total_quantity])->toArray(),
        ]);
    }

    public function headings(): array
    {
        return [];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            'A1' => ['font' => ['bold' => true, 'size' => 16]],
            'A2:C2' => ['font' => ['bold' => true]],
            'A5:C5' => ['font' => ['bold' => true]],
        ];
    }
}
