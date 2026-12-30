<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransactionsReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private int $rowNumber = 0;

    public function __construct(
        private readonly Collection $transactions
    ) {}

    public function collection(): Collection
    {
        return $this->transactions;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Jam',
            'Judul Transaksi',
            'Jenis',
            'Kategori',
            'Dompet',
            'Nominal (Rp)',
            'Catatan',
        ];
    }

    public function map($tx): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $tx->transaction_date?->format('d/m/Y') ?? '-',
            $tx->transaction_time ? substr($tx->transaction_time, 0, 5) : '-',
            $tx->title,
            $tx->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
            $tx->category?->name ?? '-',
            $tx->wallet?->name ?? '-',
            (float) $tx->amount,
            $tx->notes ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '211A3D'],
                ],
            ],
        ];
    }
}
