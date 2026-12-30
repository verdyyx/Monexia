<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Debt;
use App\Models\SavingGoal;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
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
        $periodEnd = $periodStart->copy()->endOfMonth();
        $prevStart = $periodStart->copy()->subMonth()->startOfMonth();
        $prevEnd = $periodStart->copy()->subMonth()->endOfMonth();

        // Dompet
        $wallets = $user->wallets()
            ->orderByDesc('is_primary')
            ->orderBy('name')
            ->get();

        $totalBalance = (float) $wallets->sum('current_balance');
        $primaryWallet = $wallets->firstWhere('is_primary', true) ?? $wallets->first();

        // Ringkasan Bulan Dipilih
        $monthIncome = (float) $user->transactions()
            ->where('type', 'income')
            ->whereBetween('transaction_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->sum('amount');

        $monthExpense = (float) $user->transactions()
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->sum('amount');

        $prevIncome = (float) $user->transactions()
            ->where('type', 'income')
            ->whereBetween('transaction_date', [$prevStart->toDateString(), $prevEnd->toDateString()])
            ->sum('amount');

        $prevExpense = (float) $user->transactions()
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$prevStart->toDateString(), $prevEnd->toDateString()])
            ->sum('amount');

        $netFlow = $monthIncome - $monthExpense;
        $prevNetFlow = $prevIncome - $prevExpense;

        if ($prevNetFlow != 0.0) {
            $deltaPercent = round((($netFlow - $prevNetFlow) / abs($prevNetFlow)) * 100, 1);
        } elseif ($netFlow > 0) {
            $deltaPercent = 100.0;
        } elseif ($netFlow < 0) {
            $deltaPercent = -100.0;
        } else {
            $deltaPercent = 0.0;
        }

        // Tabungan & Hutang Bulan Ini
        $savingGoals = SavingGoal::where('user_id', $user->id)
            ->orderByRaw("FIELD(status, 'active', 'paused', 'completed')")
            ->orderBy('deadline')
            ->get();
        $totalSavings = (float) $savingGoals->sum('current_amount');

        $monthlyDebtRemaining = (float) Debt::where('user_id', $user->id)
            ->where('type', 'payable')
            ->where('status', '!=', 'paid')
            ->get()
            ->sum(fn (Debt $d) => max(0, (float) $d->total_amount - (float) $d->paid_amount));

        // Transaksi terbaru
        $latestTx = $user->transactions()
            ->with(['category:id,name,icon,color_hex', 'wallet:id,name'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('transaction_time')
            ->orderByDesc('id')
            ->first();

        $recentTransactions = $user->transactions()
            ->with(['category:id,name,icon,color_hex', 'wallet:id,name'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('transaction_time')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        // Data grafik harian bulan terpilih
        $daysInMonth = $periodStart->daysInMonth;
        $dailyRows = Transaction::where('user_id', $user->id)
            ->whereBetween('transaction_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->selectRaw('DAY(transaction_date) as day, type, SUM(amount) as total')
            ->groupByRaw('DAY(transaction_date), type')
            ->get();

        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];
        $incomeByDay = [];
        $expenseByDay = [];

        foreach ($dailyRows as $row) {
            if ($row->type === 'income') {
                $incomeByDay[(int) $row->day] = (float) $row->total;
            } else {
                $expenseByDay[(int) $row->day] = (float) $row->total;
            }
        }

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $chartLabels[] = $d . ' ' . $periodStart->locale('id')->translatedFormat('M');
            $chartIncome[] = $incomeByDay[$d] ?? 0;
            $chartExpense[] = $expenseByDay[$d] ?? 0;
        }

        // Insight sederhana berbasis aturan
        $insight = $this->buildInsight($monthIncome, $monthExpense, $prevExpense, $monthlyDebtRemaining);

        // Cek peringatan anggaran bulan dipilih
        $spentByCategory = Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $budgetAlerts = Budget::where('user_id', $user->id)
            ->where('month', $periodStart->month)
            ->where('year', $periodStart->year)
            ->with('category:id,name')
            ->get()
            ->map(function (Budget $b) use ($spentByCategory) {
                $spent = (float) ($spentByCategory[$b->category_id] ?? 0);
                $limit = (float) $b->limit_amount;
                $pct = $limit > 0 ? round(($spent / $limit) * 100, 1) : 0;

                return [
                    'category' => $b->category?->name ?? 'Kategori',
                    'percent' => $pct,
                    'level' => $pct >= 100 ? 'over' : ($pct >= $b->alert_threshold ? 'warning' : 'safe'),
                ];
            })
            ->whereIn('level', ['over', 'warning'])
            ->sortByDesc('percent')
            ->values();

        $prevMonthParam = $periodStart->copy()->subMonth()->format('Y-m');
        $nextMonthParam = $periodStart->copy()->addMonth()->format('Y-m');

        return view('user.dashboard', compact(
            'wallets',
            'totalBalance',
            'primaryWallet',
            'monthIncome',
            'monthExpense',
            'netFlow',
            'deltaPercent',
            'savingGoals',
            'totalSavings',
            'monthlyDebtRemaining',
            'latestTx',
            'recentTransactions',
            'periodStart',
            'periodEnd',
            'selectedMonth',
            'prevMonthParam',
            'nextMonthParam',
            'chartLabels',
            'chartIncome',
            'chartExpense',
            'insight',
            'budgetAlerts'
        ));
    }

    private function buildInsight(float $income, float $expense, float $prevExpense, float $debtRemaining): array
    {
        if ($income <= 0 && $expense <= 0) {
            return [
                'title' => 'Mulai Catat Transaksi Bulan Ini',
                'body' => 'Belum ada aktivitas keuangan pada periode ini. Tambahkan pemasukan atau pengeluaran pertama Anda agar arus kas langsung terpantau.',
                'tone' => 'lavender',
            ];
        }

        if ($expense > $income && $income > 0) {
            $diff = rupiah($expense - $income);
            return [
                'title' => 'Pengeluaran Melebihi Pemasukan',
                'body' => "Pengeluaran bulan ini lebih besar {$diff} dari pemasukan. Pertimbangkan menunda belanja non-prioritas.",
                'tone' => 'expense',
            ];
        }

        if ($income > 0) {
            $savingRate = round((($income - $expense) / $income) * 100);
            if ($savingRate >= 30) {
                return [
                    'title' => "Rasio Sisa Dana Sangat Baik ({$savingRate}%)",
                    'body' => 'Anda menyisihkan lebih dari 30% pemasukan bulan ini. Pertahankan disiplin ini dan alokasikan ke target tabungan.',
                    'tone' => 'income',
                ];
            }
        }

        if ($prevExpense > 0 && $expense > $prevExpense * 1.15) {
            $pct = round((($expense - $prevExpense) / $prevExpense) * 100);
            return [
                'title' => "Pengeluaran Naik {$pct}% dari Bulan Lalu",
                'body' => 'Tinjau daftar transaksi terbaru Anda untuk melihat kategori yang paling banyak menyerap anggaran bulan ini.',
                'tone' => 'warning',
            ];
        }

        if ($debtRemaining > 0) {
            return [
                'title' => 'Pantau Sisa Hutang Aktif',
                'body' => 'Masih ada sisa kewajiban hutang sebesar ' . rupiah($debtRemaining) . '. Sisihkan sebagian arus kas agar tetap sesuai jatuh tempo.',
                'tone' => 'lavender',
            ];
        }

        return [
            'title' => 'Arus Kas Bulan Ini Terkendali',
            'body' => 'Pemasukan dan pengeluaran Anda berada dalam jalur yang sehat. Teruskan kebiasaan mencatat setiap transaksi secara rutin.',
            'tone' => 'income',
        ];
    }
}
