<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $search = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', 'all');
        $walletId = $request->query('wallet_id');
        $categoryId = $request->query('category_id');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        if (! in_array($type, ['all', 'income', 'expense'], true)) {
            $type = 'all';
        }

        $baseQuery = Transaction::where('user_id', $user->id)
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', '%' . $search . '%')
                        ->orWhere('notes', 'like', '%' . $search . '%');
                });
            })
            ->when($type !== 'all', fn ($q) => $q->where('type', $type))
            ->when($walletId, fn ($q) => $q->where('wallet_id', $walletId))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($dateFrom, fn ($q) => $q->whereDate('transaction_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('transaction_date', '<=', $dateTo));

        $summaryIncome = (float) (clone $baseQuery)->where('type', 'income')->sum('amount');
        $summaryExpense = (float) (clone $baseQuery)->where('type', 'expense')->sum('amount');

        $transactions = $baseQuery
            ->with(['wallet:id,name,type', 'category:id,name,color_hex'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('transaction_time')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $wallets = $user->wallets()->orderByDesc('is_primary')->orderBy('name')->get();
        $categories = Category::accessibleBy($user->id)->orderBy('type')->orderBy('name')->get();

        return view('user.transactions.index', compact(
            'transactions',
            'wallets',
            'categories',
            'search',
            'type',
            'walletId',
            'categoryId',
            'dateFrom',
            'dateTo',
            'summaryIncome',
            'summaryExpense'
        ));
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        $wallets = $user->wallets()->orderByDesc('is_primary')->orderBy('name')->get();
        $categories = Category::accessibleBy($user->id)->orderBy('name')->get();
        $defaultType = in_array($request->query('type'), ['income', 'expense'], true)
            ? $request->query('type')
            : 'expense';

        return view('user.transactions.form', [
            'transaction' => null,
            'wallets' => $wallets,
            'categories' => $categories,
            'defaultType' => $defaultType,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'title' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'wallet_id' => ['required', 'integer'],
            'category_id' => ['required', 'integer'],
            'transaction_date' => ['required', 'date'],
            'transaction_time' => ['nullable', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'type.required' => 'Jenis transaksi wajib dipilih.',
            'title.required' => 'Judul transaksi wajib diisi.',
            'amount.required' => 'Nominal wajib diisi.',
            'amount.gt' => 'Nominal harus lebih dari Rp 0.',
            'wallet_id.required' => 'Dompet wajib dipilih.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
        ]);

        $user = $request->user();

        $category = Category::accessibleBy($user->id)
            ->where('id', $validated['category_id'])
            ->where('type', $validated['type'])
            ->first();

        if (! $category) {
            return back()->with('error', 'Kategori tidak valid atau tidak sesuai dengan jenis transaksi.')->withInput();
        }

        try {
            DB::transaction(function () use ($user, $validated, $category) {
                $wallet = Wallet::where('id', $validated['wallet_id'])
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $amount = (float) $validated['amount'];

                if ($validated['type'] === 'expense' && (float) $wallet->current_balance < $amount) {
                    throw new \RuntimeException(
                        "Saldo {$wallet->name} tidak mencukupi untuk pengeluaran " . rupiah($amount) . ' (tersedia ' . rupiah($wallet->current_balance) . ').'
                    );
                }

                Transaction::create([
                    'user_id' => $user->id,
                    'wallet_id' => $wallet->id,
                    'category_id' => $category->id,
                    'type' => $validated['type'],
                    'amount' => $amount,
                    'transaction_date' => $validated['transaction_date'],
                    'transaction_time' => ! empty($validated['transaction_time']) ? $validated['transaction_time'] . ':00' : now()->format('H:i:s'),
                    'title' => $validated['title'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                if ($validated['type'] === 'income') {
                    $wallet->increment('current_balance', $amount);
                } else {
                    $wallet->decrement('current_balance', $amount);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dicatat dan saldo dompet telah diperbarui.');
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        abort_if($transaction->user_id !== $request->user()->id, 403);

        $user = $request->user();
        $wallets = $user->wallets()->orderByDesc('is_primary')->orderBy('name')->get();
        $categories = Category::accessibleBy($user->id)->orderBy('name')->get();

        return view('user.transactions.form', [
            'transaction' => $transaction,
            'wallets' => $wallets,
            'categories' => $categories,
            'defaultType' => $transaction->type,
        ]);
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_if($transaction->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'title' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'wallet_id' => ['required', 'integer'],
            'category_id' => ['required', 'integer'],
            'transaction_date' => ['required', 'date'],
            'transaction_time' => ['nullable', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'title.required' => 'Judul transaksi wajib diisi.',
            'amount.gt' => 'Nominal harus lebih dari Rp 0.',
        ]);

        $user = $request->user();

        $category = Category::accessibleBy($user->id)
            ->where('id', $validated['category_id'])
            ->where('type', $validated['type'])
            ->first();

        if (! $category) {
            return back()->with('error', 'Kategori tidak valid atau tidak sesuai dengan jenis transaksi.')->withInput();
        }

        try {
            DB::transaction(function () use ($user, $transaction, $validated, $category) {
                $tx = Transaction::where('id', $transaction->id)->lockForUpdate()->firstOrFail();

                // Batalkan efek transaksi lama pada dompet lama
                $oldWallet = Wallet::where('id', $tx->wallet_id)->where('user_id', $user->id)->lockForUpdate()->firstOrFail();
                if ($tx->type === 'income') {
                    $oldWallet->decrement('current_balance', (float) $tx->amount);
                } else {
                    $oldWallet->increment('current_balance', (float) $tx->amount);
                }

                // Terapkan efek transaksi baru pada dompet baru
                $newWallet = ($oldWallet->id === (int) $validated['wallet_id'])
                    ? $oldWallet->refresh()
                    : Wallet::where('id', $validated['wallet_id'])->where('user_id', $user->id)->lockForUpdate()->firstOrFail();

                $newAmount = (float) $validated['amount'];

                if ($validated['type'] === 'expense' && (float) $newWallet->current_balance < $newAmount) {
                    throw new \RuntimeException(
                        "Saldo {$newWallet->name} tidak mencukupi untuk pengeluaran " . rupiah($newAmount) . ' (tersedia ' . rupiah($newWallet->current_balance) . ').'
                    );
                }

                if ($validated['type'] === 'income') {
                    $newWallet->increment('current_balance', $newAmount);
                } else {
                    $newWallet->decrement('current_balance', $newAmount);
                }

                $tx->update([
                    'wallet_id' => $newWallet->id,
                    'category_id' => $category->id,
                    'type' => $validated['type'],
                    'amount' => $newAmount,
                    'transaction_date' => $validated['transaction_date'],
                    'transaction_time' => ! empty($validated['transaction_time']) ? $validated['transaction_time'] . ':00' : $tx->transaction_time,
                    'title' => $validated['title'],
                    'notes' => $validated['notes'] ?? null,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui dan saldo dompet telah disesuaikan.');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_if($transaction->user_id !== $request->user()->id, 403);

        DB::transaction(function () use ($request, $transaction) {
            $tx = Transaction::where('id', $transaction->id)->lockForUpdate()->firstOrFail();
            $wallet = Wallet::where('id', $tx->wallet_id)
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->first();

            if ($wallet) {
                if ($tx->type === 'income') {
                    $wallet->decrement('current_balance', (float) $tx->amount);
                } else {
                    $wallet->increment('current_balance', (float) $tx->amount);
                }
            }

            $tx->delete();
        });

        return back()->with('success', 'Transaksi berhasil dihapus dan saldo dompet telah dikembalikan.');
    }
}
