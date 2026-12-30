<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Debt;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AnalysisController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $selectedMonth = $request->query('month', now()->format('Y-m'));
        try {
            $periodStart = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        } catch (\Throwable) {
            $periodStart = now()->startOfMonth();
            $selectedMonth = $periodStart->format('Y-m');
        }

        $rangeMonths = (int) $request->query('range', 6);
        if (! in_array($rangeMonths, [3, 6, 12], true)) {
            $rangeMonths = 6;
        }

        $periodEnd = $periodStart->copy()->endOfMonth();
        $prevStart = $periodStart->copy()->subMonth()->startOfMonth();
        $prevEnd = $periodStart->copy()->subMonth()->endOfMonth();

        // 1. Tren Bulanan (N bulan terakhir hingga bulan terpilih)
        $trendStart = $periodStart->copy()->subMonths($rangeMonths - 1)->startOfMonth();
        $monthlyRows = Transaction::where('user_id', $user->id)
            ->whereBetween('transaction_date', [$trendStart->toDateString(), $periodEnd->toDateString()])
            ->selectRaw("DATE_FORMAT(transaction_date, '%Y-%m') as ym, type, SUM(amount) as total")
            ->groupByRaw("DATE_FORMAT(transaction_date, '%Y-%m'), type")
            ->get();

        $incomeByYm = [];
        $expenseByYm = [];
        foreach ($monthlyRows as $row) {
            if ($row->type === 'income') {
                $incomeByYm[$row->ym] = (float) $row->total;
            } else {
                $expenseByYm[$row->ym] = (float) $row->total;
            }
        }

        $trendLabels = [];
        $trendIncome = [];
        $trendExpense = [];
        $trendNet = [];

        for ($i = 0; $i < $rangeMonths; $i++) {
            $m = $trendStart->copy()->addMonths($i);
            $ym = $m->format('Y-m');
            $inc = $incomeByYm[$ym] ?? 0.0;
            $exp = $expenseByYm[$ym] ?? 0.0;

            $trendLabels[] = $m->locale('id')->translatedFormat('M Y');
            $trendIncome[] = $inc;
            $trendExpense[] = $exp;
            $trendNet[] = $inc - $exp;
        }

        // 2. Komposisi Pengeluaran Bulan Dipilih
        $expenseBreakdown = Transaction::where('transactions.user_id', $user->id)
            ->where('transactions.type', 'expense')
            ->whereBetween('transactions.transaction_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->join('categories', 'categories.id', '=', 'transactions.category_id')
            ->selectRaw('categories.id, categories.name, categories.color_hex, SUM(transactions.amount) as total, COUNT(*) as tx_count')
            ->groupBy('categories.id', 'categories.name', 'categories.color_hex')
            ->orderByDesc('total')
            ->get();

        $monthIncome = (float) ($incomeByYm[$selectedMonth] ?? 0.0);
        $monthExpense = (float) ($expenseByYm[$selectedMonth] ?? 0.0);
        $monthNet = $monthIncome - $monthExpense;

        $prevYm = $prevStart->format('Y-m');
        $prevIncome = (float) Transaction::where('user_id', $user->id)
            ->where('type', 'income')
            ->whereBetween('transaction_date', [$prevStart->toDateString(), $prevEnd->toDateString()])
            ->sum('amount');
        $prevExpense = (float) Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$prevStart->toDateString(), $prevEnd->toDateString()])
            ->sum('amount');
        $prevNet = $prevIncome - $prevExpense;

        $incomeChangePct = $this->calcDeltaPercent($monthIncome, $prevIncome);
        $expenseChangePct = $this->calcDeltaPercent($monthExpense, $prevExpense);
        $netChangePct = $this->calcDeltaPercent($monthNet, $prevNet);

        $savingRate = $monthIncome > 0 ? round((($monthIncome - $monthExpense) / $monthIncome) * 100, 1) : 0.0;

        // 3. Insight Berbasis Aturan
        $insights = $this->generateInsights(
            $user->id,
            $periodStart,
            $monthIncome,
            $monthExpense,
            $prevExpense,
            $savingRate,
            $expenseBreakdown
        );

        $prevMonthParam = $prevYm;
        $nextMonthParam = $periodStart->copy()->addMonth()->format('Y-m');

        return view('user.analysis.index', compact(
            'periodStart',
            'selectedMonth',
            'rangeMonths',
            'prevMonthParam',
            'nextMonthParam',
            'trendLabels',
            'trendIncome',
            'trendExpense',
            'trendNet',
            'expenseBreakdown',
            'monthIncome',
            'monthExpense',
            'monthNet',
            'prevIncome',
            'prevExpense',
            'prevNet',
            'incomeChangePct',
            'expenseChangePct',
            'netChangePct',
            'savingRate',
            'insights'
        ));
    }

    private function calcDeltaPercent(float $current, float $previous): ?float
    {
        if ($previous == 0.0) {
            return $current == 0.0 ? 0.0 : null;
        }

        return round((($current - $previous) / abs($previous)) * 100, 1);
    }

    private function generateInsights(
        int $userId,
        Carbon $periodStart,
        float $income,
        float $expense,
        float $prevExpense,
        float $savingRate,
        $expenseBreakdown
    ): array {
        $insights = [];

        if ($income <= 0 && $expense <= 0) {
            $insights[] = [
                'tone' => 'lavender',
                'tag' => 'Aktivitas',
                'title' => 'Belum Ada Data pada Periode Ini',
                'body' => 'Catat pemasukan dan pengeluaran bulan ini agar Monexia dapat menyusun analisis dan rekomendasi otomatis.',
            ];

            return $insights;
        }

        // Aturan 1: Rasio Tabungan / Sisa Dana
        if ($income > 0) {
            if ($expense > $income) {
                $insights[] = [
                    'tone' => 'expense',
                    'tag' => 'Defisit',
                    'title' => 'Pengeluaran Melebihi Pemasukan',
                    'body' => 'Defisit sebesar ' . rupiah($expense - $income) . ' bulan ini. Evaluasi pos pengeluaran terbesar agar saldo tidak terus tergerus.',
                ];
            } elseif ($savingRate >= 30) {
                $insights[] = [
                    'tone' => 'income',
                    'tag' => 'Sehat',
                    'title' => "Rasio Sisa Dana Optimal ({$savingRate}%)",
                    'body' => 'Anda berhasil menyisihkan lebih dari 30% pemasukan. Alokasikan ke target tabungan atau dana darurat.',
                ];
            } elseif ($savingRate >= 10) {
                $insights[] = [
                    'tone' => 'lavender',
                    'tag' => 'Cukup Baik',
                    'title' => "Rasio Sisa Dana {$savingRate}%",
                    'body' => 'Arus kas positif. Coba tingkatkan porsi tabungan menuju 20–30% dengan menekan pengeluaran non-rutin.',
                ];
            } else {
                $insights[] = [
                    'tone' => 'warning',
                    'tag' => 'Waspada',
                    'title' => "Margin Tabungan Tipis ({$savingRate}%)",
                    'body' => 'Sisa dana kurang dari 10% pemasukan. Sisihkan dana tabungan di awal bulan sebelum berbelanja.',
                ];
            }
        }

        // Aturan 2: Perbandingan Pengeluaran vs Bulan Lalu
        if ($prevExpense > 0) {
            $diffPct = round((($expense - $prevExpense) / $prevExpense) * 100, 1);
            if ($diffPct >= 15) {
                $insights[] = [
                    'tone' => 'warning',
                    'tag' => 'Tren Naik',
                    'title' => "Pengeluaran Naik {$diffPct}% vs Bulan Lalu",
                    'body' => 'Pengeluaran bulan ini lebih tinggi ' . rupiah($expense - $prevExpense) . ' dibanding bulan sebelumnya.',
                ];
            } elseif ($diffPct <= -10) {
                $savedPct = abs($diffPct);
                $insights[] = [
                    'tone' => 'income',
                    'tag' => 'Hemat',
                    'title' => "Pengeluaran Turun {$savedPct}% vs Bulan Lalu",
                    'body' => 'Penghematan sebesar ' . rupiah($prevExpense - $expense) . ' dibanding bulan lalu. Pertahankan ritme ini!',
                ];
            }
        }

        // Aturan 3: Kategori Pengeluaran Terbesar
        $topCategory = $expenseBreakdown->first();
        if ($topCategory && $expense > 0) {
            $share = round(((float) $topCategory->total / $expense) * 100, 1);
            if ($share >= 35) {
                $insights[] = [
                    'tone' => 'lavender',
                    'tag' => 'Dominan',
                    'title' => "Pos Terbesar: {$topCategory->name} ({$share}%)",
                    'body' => rupiah($topCategory->total) . " terserap pada kategori {$topCategory->name} dari total {$topCategory->tx_count} transaksi.",
                ];
            }
        }

        // Aturan 4: Cek Anggaran Terlewati / Hampir Habis
        $budgets = Budget::where('user_id', $userId)
            ->where('month', $periodStart->month)
            ->where('year', $periodStart->year)
            ->with('category:id,name')
            ->get();

        if ($budgets->isNotEmpty()) {
            $spentMap = $expenseBreakdown->pluck('total', 'id');
            $overNames = [];
            foreach ($budgets as $b) {
                $spent = (float) ($spentMap[$b->category_id] ?? 0);
                if ((float) $b->limit_amount > 0 && $spent >= (float) $b->limit_amount) {
                    $overNames[] = $b->category?->name ?? 'Kategori';
                }
            }
            if (count($overNames) > 0) {
                $insights[] = [
                    'tone' => 'expense',
                    'tag' => 'Anggaran',
                    'title' => count($overNames) . ' Anggaran Melewati Batas',
                    'body' => 'Kategori ' . implode(', ', $overNames) . ' telah melewati batas anggaran bulan ini.',
                ];
            }
        }

        // Aturan 5: Hutang Jatuh Tempo
        $overdueDebts = Debt::where('user_id', $userId)
            ->where('type', 'payable')
            ->where('status', '!=', 'paid')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->count();

        if ($overdueDebts > 0) {
            $insights[] = [
                'tone' => 'expense',
                'tag' => 'Jatuh Tempo',
                'title' => "{$overdueDebts} Hutang Lewat Jatuh Tempo",
                'body' => 'Segera periksa menu Hutang & Piutang untuk menyelesaikan kewajiban yang melewati tenggat.',
            ];
        }

        return $insights;
    }
}
