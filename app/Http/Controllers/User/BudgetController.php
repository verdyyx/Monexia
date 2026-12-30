<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $selectedMonth = $request->query('month', now()->format('Y-m'));
        try {
            $period = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        } catch (\Throwable) {
            $period = now()->startOfMonth();
            $selectedMonth = $period->format('Y-m');
        }

        $periodStart = $period->copy()->startOfMonth()->toDateString();
        $periodEnd = $period->copy()->endOfMonth()->toDateString();

        // Hitung realisasi pengeluaran per kategori pada bulan terpilih
        $spentByCategory = Transaction::where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$periodStart, $periodEnd])
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $budgets = Budget::where('user_id', $user->id)
            ->where('month', $period->month)
            ->where('year', $period->year)
            ->with('category:id,name,color_hex')
            ->get()
            ->map(function (Budget $budget) use ($spentByCategory) {
                $spent = (float) ($spentByCategory[$budget->category_id] ?? 0);
                $limit = (float) $budget->limit_amount;
                $percent = $limit > 0 ? round(($spent / $limit) * 100, 1) : 0;

                $level = 'safe';
                if ($percent >= 100) {
                    $level = 'over';
                } elseif ($percent >= $budget->alert_threshold) {
                    $level = 'warning';
                }

                $budget->spent_amount = $spent;
                $budget->remaining_amount = $limit - $spent;
                $budget->usage_percent = $percent;
                $budget->alert_level = $level;

                return $budget;
            })
            ->sortByDesc('usage_percent')
            ->values();

        $totalLimit = (float) $budgets->sum('limit_amount');
        $totalSpent = (float) $budgets->sum('spent_amount');
        $overCount = $budgets->where('alert_level', 'over')->count();
        $warningCount = $budgets->where('alert_level', 'warning')->count();

        $usedCategoryIds = $budgets->pluck('category_id')->all();
        $availableCategories = Category::accessibleBy($user->id)
            ->where('type', 'expense')
            ->whereNotIn('id', $usedCategoryIds)
            ->orderBy('name')
            ->get();

        $prevMonthParam = $period->copy()->subMonth()->format('Y-m');
        $nextMonthParam = $period->copy()->addMonth()->format('Y-m');

        return view('user.budgets.index', compact(
            'budgets',
            'period',
            'selectedMonth',
            'prevMonthParam',
            'nextMonthParam',
            'totalLimit',
            'totalSpent',
            'overCount',
            'warningCount',
            'availableCategories'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'limit_amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'alert_threshold' => ['required', 'integer', 'min:10', 'max:99'],
        ], [
            'category_id.required' => 'Kategori pengeluaran wajib dipilih.',
            'limit_amount.required' => 'Batas anggaran wajib diisi.',
            'limit_amount.gt' => 'Batas anggaran harus lebih dari Rp 0.',
        ]);

        $user = $request->user();

        $category = Category::accessibleBy($user->id)
            ->where('id', $validated['category_id'])
            ->where('type', 'expense')
            ->first();

        if (! $category) {
            return back()->with('error', 'Kategori pengeluaran tidak valid.');
        }

        $exists = Budget::where('user_id', $user->id)
            ->where('category_id', $category->id)
            ->where('month', $validated['month'])
            ->where('year', $validated['year'])
            ->exists();

        if ($exists) {
            return back()->with('error', "Anggaran untuk kategori {$category->name} pada bulan tersebut sudah ada.");
        }

        Budget::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'month' => $validated['month'],
            'year' => $validated['year'],
            'limit_amount' => $validated['limit_amount'],
            'alert_threshold' => $validated['alert_threshold'],
        ]);

        return back()->with('success', "Anggaran kategori \"{$category->name}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Budget $budget): RedirectResponse
    {
        abort_if($budget->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'limit_amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'alert_threshold' => ['required', 'integer', 'min:10', 'max:99'],
        ]);

        $budget->update([
            'limit_amount' => $validated['limit_amount'],
            'alert_threshold' => $validated['alert_threshold'],
        ]);

        return back()->with('success', 'Batas anggaran berhasil diperbarui.');
    }

    public function destroy(Request $request, Budget $budget): RedirectResponse
    {
        abort_if($budget->user_id !== $request->user()->id, 403);

        $budget->delete();

        return back()->with('success', 'Anggaran berhasil dihapus.');
    }

    public function copyFromPreviousMonth(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'year' => ['required', 'integer', 'min:2020', 'max:2100'],
        ]);

        $user = $request->user();
        $target = Carbon::createFromDate($validated['year'], $validated['month'], 1);
        $prev = $target->copy()->subMonth();

        $prevBudgets = Budget::where('user_id', $user->id)
            ->where('month', $prev->month)
            ->where('year', $prev->year)
            ->get();

        if ($prevBudgets->isEmpty()) {
            return back()->with('error', 'Tidak ada anggaran pada bulan ' . $prev->locale('id')->translatedFormat('F Y') . ' untuk disalin.');
        }

        $copied = 0;
        foreach ($prevBudgets as $pb) {
            $exists = Budget::where('user_id', $user->id)
                ->where('category_id', $pb->category_id)
                ->where('month', $target->month)
                ->where('year', $target->year)
                ->exists();

            if (! $exists) {
                Budget::create([
                    'user_id' => $user->id,
                    'category_id' => $pb->category_id,
                    'month' => $target->month,
                    'year' => $target->year,
                    'limit_amount' => $pb->limit_amount,
                    'alert_threshold' => $pb->alert_threshold,
                ]);
                $copied++;
            }
        }

        if ($copied === 0) {
            return back()->with('error', 'Seluruh anggaran bulan lalu sudah ada di bulan ini.');
        }

        return back()->with('success', "Berhasil menyalin {$copied} anggaran dari " . $prev->locale('id')->translatedFormat('F Y') . '.');
    }
}
