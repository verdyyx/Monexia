<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Monexia</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1E1B2E; margin: 24px; }
        .header { border-bottom: 2px solid #A99BE8; padding-bottom: 12px; margin-bottom: 18px; }
        .brand { font-size: 20px; font-weight: bold; color: #211A3D; }
        .brand span { color: #7C6AD6; }
        .meta { font-size: 10px; color: #5B5770; margin-top: 4px; }
        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .summary-table td { border: 1px solid #E2E0EC; padding: 8px 10px; background: #F8F7FC; }
        .summary-label { font-size: 9px; color: #6C6880; text-transform: uppercase; }
        .summary-val { font-size: 13px; font-weight: bold; margin-top: 2px; }
        .income { color: #059669; }
        .expense { color: #DC2626; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #211A3D; color: #FFFFFF; padding: 7px 8px; text-align: left; font-size: 10px; }
        table.data td { border-bottom: 1px solid #E5E4EE; padding: 6px 8px; font-size: 10px; }
        .right { text-align: right; }
        .footer { margin-top: 22px; font-size: 9px; color: #7A768F; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">Monex<span>ia</span> — Laporan Keuangan Pribadi</div>
        <div class="meta">
            Pemilik Akun: <strong>{{ $user->name }}</strong> ({{ $user->email }})<br>
            Periode: <strong>{{ format_tanggal_id($dateFrom) }}</strong> s/d <strong>{{ format_tanggal_id($dateTo) }}</strong>
            &middot; Dicetak pada {{ format_tanggal_id($generatedAt, 'd M Y, H:i') }} WIB
        </div>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Pemasukan</div>
                <div class="summary-val income">{{ rupiah($totalIncome) }}</div>
            </td>
            <td>
                <div class="summary-label">Total Pengeluaran</div>
                <div class="summary-val expense">{{ rupiah($totalExpense) }}</div>
            </td>
            <td>
                <div class="summary-label">Selisih Bersih</div>
                <div class="summary-val">{{ rupiah($netAmount) }}</div>
            </td>
            <td>
                <div class="summary-label">Jumlah Transaksi</div>
                <div class="summary-val">{{ $totalCount }} transaksi</div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th style="width: 72px;">Tanggal</th>
                <th>Judul Transaksi</th>
                <th>Kategori</th>
                <th>Dompet</th>
                <th style="width: 72px;">Jenis</th>
                <th class="right" style="width: 96px;">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $index => $tx)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ format_tanggal_id($tx->transaction_date) }}</td>
                    <td>{{ $tx->title }}</td>
                    <td>{{ $tx->category?->name ?? '-' }}</td>
                    <td>{{ $tx->wallet?->name ?? '-' }}</td>
                    <td class="{{ $tx->type === 'income' ? 'income' : 'expense' }}">
                        {{ $tx->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </td>
                    <td class="right {{ $tx->type === 'income' ? 'income' : 'expense' }}">
                        {{ rupiah($tx->amount) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 18px; color: #6C6880;">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dihasilkan otomatis oleh sistem Monexia.
    </div>
</body>
</html>
