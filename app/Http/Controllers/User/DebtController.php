<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Debt;
use App\Models\DebtPayment;
use App\Models\Wallet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DebtController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $type = (string) $request->query('type', 'all');
        $status = (string) $request->query('status', 'all');

        if (! in_array($type, ['all', 'payable', 'receivable'], true)) {
            $type = 'all';
        }
        if (! in_array($status, ['all', 'unpaid', 'partial', 'paid'], true)) {
            $status = 'all';
        }

        $allDebts = Debt::where('user_id', $user->id)->get();

        $totalPayableRemaining = (float) $allDebts
            ->where('type', 'payable')
            ->where('status', '!=', 'paid')
            ->sum(fn (Debt $d) => $d->remainingAmount());

        $totalReceivableRemaining = (float) $allDebts
            ->where('type', 'receivable')
            ->where('status', '!=', 'paid')
            ->sum(fn (Debt $d) => $d->remainingAmount());

        $overdueCount = $allDebts
            ->where('status', '!=', 'paid')
            ->filter(fn (Debt $d) => $d->due_date && $d->due_date->isPast() && ! $d->due_date->isToday())
            ->count();

        $debts = Debt::where('user_id', $user->id)
            ->withCount('payments')
            ->when($type !== 'all', fn ($q) => $q->where('type', $type))
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->orderByRaw("FIELD(status, 'unpaid', 'partial', 'paid')")
            ->orderBy('due_date')
            ->paginate(10)
            ->withQueryString();

        return view('user.debts.index', compact(
            'debts',
            'type',
            'status',
            'totalPayableRemaining',
            'totalReceivableRemaining',
            'overdueCount'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['payable', 'receivable'])],
            'counterparty_name' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:150'],
            'total_amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'start_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'counterparty_name.required' => 'Nama pihak terkait wajib diisi.',
            'title.required' => 'Judul catatan wajib diisi.',
            'total_amount.gt' => 'Nominal harus lebih dari Rp 0.',
            'due_date.after_or_equal' => 'Tanggal jatuh tempo tidak boleh sebelum tanggal mulai.',
        ]);

        Debt::create([
            'user_id' => $request->user()->id,
            'type' => $validated['type'],
            'counterparty_name' => $validated['counterparty_name'],
            'title' => $validated['title'],
            'total_amount' => $validated['total_amount'],
            'paid_amount' => 0,
            'start_date' => $validated['start_date'],
            'due_date' => $validated['due_date'] ?? null,
            'status' => 'unpaid',
            'notes' => $validated['notes'] ?? null,
        ]);

        $label = $validated['type'] === 'payable' ? 'Catatan hutang' : 'Catatan piutang';

        return back()->with('success', "{$label} \"{$validated['title']}\" berhasil ditambahkan.");
    }

    public function show(Request $request, Debt $debt): View
    {
        abort_if($debt->user_id !== $request->user()->id, 403);

        $payments = $debt->payments()
            ->with('wallet:id,name')
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->paginate(12);

        $wallets = $request->user()->wallets()->orderByDesc('is_primary')->orderBy('name')->get();

        return view('user.debts.show', compact('debt', 'payments', 'wallets'));
    }

    public function update(Request $request, Debt $debt): RedirectResponse
    {
        abort_if($debt->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'counterparty_name' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:150'],
            'total_amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'start_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $total = (float) $validated['total_amount'];
        $paid = (float) $debt->paid_amount;

        if ($total < $paid) {
            return back()->with('error', 'Total nominal tidak boleh lebih kecil dari total cicilan yang sudah dibayar (' . rupiah($paid) . ').');
        }

        $status = $paid <= 0 ? 'unpaid' : ($paid >= $total ? 'paid' : 'partial');

        $debt->update([
            'counterparty_name' => $validated['counterparty_name'],
            'title' => $validated['title'],
            'total_amount' => $total,
            'start_date' => $validated['start_date'],
            'due_date' => $validated['due_date'] ?? null,
            'status' => $status,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', "Catatan \"{$validated['title']}\" berhasil diperbarui.");
    }

    public function destroy(Request $request, Debt $debt): RedirectResponse
    {
        abort_if($debt->user_id !== $request->user()->id, 403);

        $title = $debt->title;
        $debt->delete();

        return redirect()
            ->route('debts.index')
            ->with('success', "Catatan \"{$title}\" berhasil dihapus.");
    }

    public function storePayment(Request $request, Debt $debt): RedirectResponse
    {
        abort_if($debt->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'wallet_id' => ['nullable', 'integer'],
            'payment_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'amount.required' => 'Nominal cicilan wajib diisi.',
            'amount.gt' => 'Nominal cicilan harus lebih dari Rp 0.',
            'payment_date.required' => 'Tanggal pembayaran wajib diisi.',
        ]);

        $user = $request->user();
        $amount = (float) $validated['amount'];

        try {
            DB::transaction(function () use ($user, $debt, $validated, $amount) {
                $lockedDebt = Debt::where('id', $debt->id)->lockForUpdate()->firstOrFail();
                $remaining = max(0, (float) $lockedDebt->total_amount - (float) $lockedDebt->paid_amount);

                if ($remaining <= 0) {
                    throw new \RuntimeException('Catatan ini sudah berstatus lunas.');
                }
                if ($amount > $remaining) {
                    throw new \RuntimeException(
                        'Nominal cicilan melebihi sisa yang harus dibayar (' . rupiah($remaining) . ').'
                    );
                }

                $wallet = null;
                if (! empty($validated['wallet_id'])) {
                    $wallet = Wallet::where('id', $validated['wallet_id'])
                        ->where('user_id', $user->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($lockedDebt->type === 'payable') {
                        if ((float) $wallet->current_balance < $amount) {
                            throw new \RuntimeException(
                                "Saldo {$wallet->name} tidak mencukupi untuk membayar cicilan " . rupiah($amount) . '.'
                            );
                        }
                        $wallet->decrement('current_balance', $amount);
                    } else {
                        $wallet->increment('current_balance', $amount);
                    }
                }

                DebtPayment::create([
                    'debt_id' => $lockedDebt->id,
                    'user_id' => $user->id,
                    'wallet_id' => $wallet?->id,
                    'amount' => $amount,
                    'payment_date' => $validated['payment_date'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                $newPaid = (float) $lockedDebt->paid_amount + $amount;
                $newStatus = $newPaid >= (float) $lockedDebt->total_amount ? 'paid' : 'partial';

                $lockedDebt->update([
                    'paid_amount' => $newPaid,
                    'status' => $newStatus,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return back()->with('success', 'Cicilan sebesar ' . rupiah($amount) . ' berhasil dicatat.');
    }

    public function destroyPayment(Request $request, Debt $debt, DebtPayment $payment): RedirectResponse
    {
        abort_if($debt->user_id !== $request->user()->id || $payment->debt_id !== $debt->id, 403);

        DB::transaction(function () use ($debt, $payment, $request) {
            $lockedDebt = Debt::where('id', $debt->id)->lockForUpdate()->firstOrFail();
            $wallet = $payment->wallet_id
                ? Wallet::where('id', $payment->wallet_id)->where('user_id', $request->user()->id)->lockForUpdate()->first()
                : null;

            $amount = (float) $payment->amount;
            if ($wallet) {
                if ($lockedDebt->type === 'payable') {
                    $wallet->increment('current_balance', $amount);
                } else {
                    $wallet->decrement('current_balance', $amount);
                }
            }

            $payment->delete();

            $newPaid = max(0, (float) $lockedDebt->paid_amount - $amount);
            $newStatus = $newPaid <= 0 ? 'unpaid' : ($newPaid >= (float) $lockedDebt->total_amount ? 'paid' : 'partial');

            $lockedDebt->update([
                'paid_amount' => $newPaid,
                'status' => $newStatus,
            ]);
        });

        return back()->with('success', 'Riwayat cicilan berhasil dibatalkan dan status telah diperbarui.');
    }
}
