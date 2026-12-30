<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use App\Models\WalletTransfer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $wallets = $user->wallets()
            ->withCount('transactions')
            ->orderByDesc('is_primary')
            ->orderBy('name')
            ->get();

        $totalBalance = (float) $wallets->sum('current_balance');

        $transfers = $user->walletTransfers()
            ->with(['fromWallet:id,name,type', 'toWallet:id,name,type'])
            ->orderByDesc('transfer_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('user.wallets.index', compact('wallets', 'totalBalance', 'transfers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['cash', 'bank', 'ewallet'])],
            'provider_name' => ['nullable', 'string', 'max:80'],
            'account_last4' => ['nullable', 'string', 'max:10'],
            'initial_balance' => ['required', 'numeric', 'min:0', 'max:999999999999'],
            'color_hex' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_primary' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama dompet wajib diisi.',
            'type.required' => 'Jenis dompet wajib dipilih.',
            'initial_balance.required' => 'Saldo awal wajib diisi.',
            'initial_balance.min' => 'Saldo awal tidak boleh negatif.',
        ]);

        $user = $request->user();

        DB::transaction(function () use ($user, $validated, $request) {
            $isPrimary = $request->boolean('is_primary') || ! $user->wallets()->exists();

            if ($isPrimary) {
                $user->wallets()->update(['is_primary' => false]);
            }

            $icon = match ($validated['type']) {
                'bank' => 'landmark',
                'ewallet' => 'smartphone',
                default => 'banknote',
            };

            Wallet::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'type' => $validated['type'],
                'provider_name' => $validated['provider_name'] ?? null,
                'account_last4' => $validated['account_last4'] ?? null,
                'initial_balance' => $validated['initial_balance'],
                'current_balance' => $validated['initial_balance'],
                'color_hex' => $validated['color_hex'],
                'icon' => $icon,
                'is_primary' => $isPrimary,
            ]);
        });

        return back()->with('success', "Dompet \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Wallet $wallet): RedirectResponse
    {
        abort_if($wallet->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['cash', 'bank', 'ewallet'])],
            'provider_name' => ['nullable', 'string', 'max:80'],
            'account_last4' => ['nullable', 'string', 'max:10'],
            'initial_balance' => ['required', 'numeric', 'min:0', 'max:999999999999'],
            'color_hex' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_primary' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama dompet wajib diisi.',
            'initial_balance.min' => 'Saldo awal tidak boleh negatif.',
        ]);

        DB::transaction(function () use ($request, $wallet, $validated) {
            $locked = Wallet::where('id', $wallet->id)->lockForUpdate()->firstOrFail();
            $delta = (float) $validated['initial_balance'] - (float) $locked->initial_balance;

            $isPrimary = $request->boolean('is_primary');
            if ($isPrimary) {
                $request->user()->wallets()->where('id', '!=', $locked->id)->update(['is_primary' => false]);
            }

            $icon = match ($validated['type']) {
                'bank' => 'landmark',
                'ewallet' => 'smartphone',
                default => 'banknote',
            };

            $locked->update([
                'name' => $validated['name'],
                'type' => $validated['type'],
                'provider_name' => $validated['provider_name'] ?? null,
                'account_last4' => $validated['account_last4'] ?? null,
                'initial_balance' => $validated['initial_balance'],
                'current_balance' => (float) $locked->current_balance + $delta,
                'color_hex' => $validated['color_hex'],
                'icon' => $icon,
                'is_primary' => $isPrimary ?: $locked->is_primary,
            ]);
        });

        return back()->with('success', "Dompet \"{$validated['name']}\" berhasil diperbarui.");
    }

    public function destroy(Request $request, Wallet $wallet): RedirectResponse
    {
        abort_if($wallet->user_id !== $request->user()->id, 403);

        $hasHistory = $wallet->transactions()->exists()
            || $wallet->outgoingTransfers()->exists()
            || $wallet->incomingTransfers()->exists();

        if ($hasHistory) {
            return back()->with('error', 'Dompet tidak dapat dihapus karena masih memiliki riwayat transaksi atau pindah dana.');
        }

        $wasPrimary = $wallet->is_primary;
        $name = $wallet->name;
        $wallet->delete();

        if ($wasPrimary) {
            $next = $request->user()->wallets()->first();
            $next?->update(['is_primary' => true]);
        }

        return back()->with('success', "Dompet \"{$name}\" berhasil dihapus.");
    }

    public function transfer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'from_wallet_id' => ['required', 'integer'],
            'to_wallet_id' => ['required', 'integer', 'different:from_wallet_id'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'admin_fee' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'transfer_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'from_wallet_id.required' => 'Dompet asal wajib dipilih.',
            'to_wallet_id.required' => 'Dompet tujuan wajib dipilih.',
            'to_wallet_id.different' => 'Dompet tujuan harus berbeda dengan dompet asal.',
            'amount.required' => 'Nominal transfer wajib diisi.',
            'amount.gt' => 'Nominal transfer harus lebih dari Rp 0.',
            'transfer_date.required' => 'Tanggal transfer wajib diisi.',
        ]);

        $user = $request->user();
        $amount = (float) $validated['amount'];
        $fee = (float) ($validated['admin_fee'] ?? 0);
        $totalDeduct = $amount + $fee;

        try {
            DB::transaction(function () use ($user, $validated, $amount, $fee, $totalDeduct) {
                $from = Wallet::where('id', $validated['from_wallet_id'])
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $to = Wallet::where('id', $validated['to_wallet_id'])
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ((float) $from->current_balance < $totalDeduct) {
                    throw new \RuntimeException(
                        "Saldo {$from->name} tidak mencukupi. Dibutuhkan " . rupiah($totalDeduct) . ', tersedia ' . rupiah($from->current_balance) . '.'
                    );
                }

                $from->decrement('current_balance', $totalDeduct);
                $to->increment('current_balance', $amount);

                WalletTransfer::create([
                    'user_id' => $user->id,
                    'from_wallet_id' => $from->id,
                    'to_wallet_id' => $to->id,
                    'amount' => $amount,
                    'admin_fee' => $fee,
                    'transfer_date' => $validated['transfer_date'],
                    'notes' => $validated['notes'] ?? null,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return back()->with('success', 'Pindah dana sebesar ' . rupiah($amount) . ' berhasil dilakukan.');
    }

    public function destroyTransfer(Request $request, WalletTransfer $transfer): RedirectResponse
    {
        abort_if($transfer->user_id !== $request->user()->id, 403);

        DB::transaction(function () use ($transfer) {
            $from = Wallet::where('id', $transfer->from_wallet_id)->lockForUpdate()->first();
            $to = Wallet::where('id', $transfer->to_wallet_id)->lockForUpdate()->first();

            if ($from) {
                $from->increment('current_balance', (float) $transfer->amount + (float) $transfer->admin_fee);
            }
            if ($to) {
                $to->decrement('current_balance', (float) $transfer->amount);
            }

            $transfer->delete();
        });

        return back()->with('success', 'Riwayat pindah dana dibatalkan dan saldo kedua dompet telah dikembalikan.');
    }
}
