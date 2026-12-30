<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SavingDeposit;
use App\Models\SavingGoal;
use App\Models\Wallet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SavingGoalController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $goals = SavingGoal::where('user_id', $user->id)
            ->withCount('deposits')
            ->orderByRaw("FIELD(status, 'active', 'paused', 'completed')")
            ->orderBy('deadline')
            ->get();

        $totalTarget = (float) $goals->sum('target_amount');
        $totalSaved = (float) $goals->sum('current_amount');
        $overallPercent = $totalTarget > 0 ? min(100, round(($totalSaved / $totalTarget) * 100, 1)) : 0;
        $completedCount = $goals->where('status', 'completed')->count();

        $wallets = $user->wallets()->orderByDesc('is_primary')->orderBy('name')->get();

        return view('user.savings.index', compact(
            'goals',
            'totalTarget',
            'totalSaved',
            'overallPercent',
            'completedCount',
            'wallets'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'target_amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'deadline' => ['nullable', 'date'],
            'color_hex' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama target tabungan wajib diisi.',
            'target_amount.required' => 'Nominal target wajib diisi.',
            'target_amount.gt' => 'Nominal target harus lebih dari Rp 0.',
        ]);

        SavingGoal::create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'],
            'target_amount' => $validated['target_amount'],
            'current_amount' => 0,
            'deadline' => $validated['deadline'] ?? null,
            'icon' => 'shield',
            'color_hex' => $validated['color_hex'],
            'status' => 'active',
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', "Target tabungan \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function show(Request $request, SavingGoal $savingGoal): View
    {
        abort_if($savingGoal->user_id !== $request->user()->id, 403);

        $deposits = $savingGoal->deposits()
            ->with('wallet:id,name')
            ->orderByDesc('deposit_date')
            ->orderByDesc('id')
            ->paginate(12);

        $wallets = $request->user()->wallets()->orderByDesc('is_primary')->orderBy('name')->get();

        return view('user.savings.show', compact('savingGoal', 'deposits', 'wallets'));
    }

    public function update(Request $request, SavingGoal $savingGoal): RedirectResponse
    {
        abort_if($savingGoal->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'target_amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'deadline' => ['nullable', 'date'],
            'color_hex' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'status' => ['required', Rule::in(['active', 'paused', 'completed'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama target tabungan wajib diisi.',
            'target_amount.gt' => 'Nominal target harus lebih dari Rp 0.',
        ]);

        $status = $validated['status'];
        if ((float) $savingGoal->current_amount >= (float) $validated['target_amount'] && $status === 'active') {
            $status = 'completed';
        }

        $savingGoal->update([
            'name' => $validated['name'],
            'target_amount' => $validated['target_amount'],
            'deadline' => $validated['deadline'] ?? null,
            'color_hex' => $validated['color_hex'],
            'status' => $status,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', "Target tabungan \"{$validated['name']}\" berhasil diperbarui.");
    }

    public function destroy(Request $request, SavingGoal $savingGoal): RedirectResponse
    {
        abort_if($savingGoal->user_id !== $request->user()->id, 403);

        $name = $savingGoal->name;
        $savingGoal->delete();

        return redirect()
            ->route('savings.index')
            ->with('success', "Target tabungan \"{$name}\" berhasil dihapus.");
    }

    public function storeDeposit(Request $request, SavingGoal $savingGoal): RedirectResponse
    {
        abort_if($savingGoal->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'direction' => ['required', Rule::in(['deposit', 'withdraw'])],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'wallet_id' => ['nullable', 'integer'],
            'deposit_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'amount.required' => 'Nominal wajib diisi.',
            'amount.gt' => 'Nominal harus lebih dari Rp 0.',
            'deposit_date.required' => 'Tanggal wajib diisi.',
        ]);

        $user = $request->user();
        $amount = (float) $validated['amount'];
        $direction = $validated['direction'];

        try {
            DB::transaction(function () use ($user, $savingGoal, $validated, $amount, $direction) {
                $goal = SavingGoal::where('id', $savingGoal->id)->lockForUpdate()->firstOrFail();

                $wallet = null;
                if (! empty($validated['wallet_id'])) {
                    $wallet = Wallet::where('id', $validated['wallet_id'])
                        ->where('user_id', $user->id)
                        ->lockForUpdate()
                        ->firstOrFail();
                }

                if ($direction === 'deposit') {
                    if ($wallet && (float) $wallet->current_balance < $amount) {
                        throw new \RuntimeException(
                            "Saldo {$wallet->name} tidak mencukupi untuk setoran " . rupiah($amount) . ' (tersedia ' . rupiah($wallet->current_balance) . ').'
                        );
                    }
                    $wallet?->decrement('current_balance', $amount);
                    $newAmount = (float) $goal->current_amount + $amount;
                } else {
                    if ((float) $goal->current_amount < $amount) {
                        throw new \RuntimeException(
                            'Saldo tabungan tidak mencukupi untuk penarikan ' . rupiah($amount) . ' (tersedia ' . rupiah($goal->current_amount) . ').'
                        );
                    }
                    $wallet?->increment('current_balance', $amount);
                    $newAmount = (float) $goal->current_amount - $amount;
                }

                SavingDeposit::create([
                    'saving_goal_id' => $goal->id,
                    'user_id' => $user->id,
                    'wallet_id' => $wallet?->id,
                    'direction' => $direction,
                    'amount' => $amount,
                    'deposit_date' => $validated['deposit_date'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                $newStatus = $goal->status;
                if ($newAmount >= (float) $goal->target_amount) {
                    $newStatus = 'completed';
                } elseif ($goal->status === 'completed') {
                    $newStatus = 'active';
                }

                $goal->update([
                    'current_amount' => $newAmount,
                    'status' => $newStatus,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        $label = $direction === 'deposit' ? 'Setoran tabungan' : 'Penarikan tabungan';

        return back()->with('success', "{$label} sebesar " . rupiah($amount) . ' berhasil dicatat.');
    }

    public function destroyDeposit(Request $request, SavingGoal $savingGoal, SavingDeposit $deposit): RedirectResponse
    {
        abort_if($savingGoal->user_id !== $request->user()->id || $deposit->saving_goal_id !== $savingGoal->id, 403);

        DB::transaction(function () use ($savingGoal, $deposit, $request) {
            $goal = SavingGoal::where('id', $savingGoal->id)->lockForUpdate()->firstOrFail();
            $wallet = $deposit->wallet_id
                ? Wallet::where('id', $deposit->wallet_id)->where('user_id', $request->user()->id)->lockForUpdate()->first()
                : null;

            $amount = (float) $deposit->amount;
            if ($deposit->direction === 'deposit') {
                $wallet?->increment('current_balance', $amount);
                $newAmount = max(0, (float) $goal->current_amount - $amount);
            } else {
                $wallet?->decrement('current_balance', $amount);
                $newAmount = (float) $goal->current_amount + $amount;
            }

            $deposit->delete();

            $goal->update([
                'current_amount' => $newAmount,
                'status' => $newAmount >= (float) $goal->target_amount ? 'completed' : 'active',
            ]);
        });

        return back()->with('success', 'Riwayat tabungan berhasil dibatalkan dan saldo telah disesuaikan.');
    }
}
