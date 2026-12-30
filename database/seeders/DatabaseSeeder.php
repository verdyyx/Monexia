<?php

namespace Database\Seeders;

use App\Models\AdminActivityLog;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Debt;
use App\Models\DebtPayment;
use App\Models\SavingDeposit;
use App\Models\SavingGoal;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransfer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        // 1. Admin Default
        $admin = User::updateOrCreate(
            ['email' => 'admin@monexia.test'],
            [
                'name' => 'Admin Monexia',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'status' => 'active',
                'phone' => '081200000001',
                'approved_at' => now(),
            ]
        );

        // 2. User Contoh Aktif
        $user = User::updateOrCreate(
            ['email' => 'user@monexia.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('user12345'),
                'role' => 'user',
                'status' => 'active',
                'phone' => '081234567890',
                'approved_at' => now()->subDays(45),
                'approved_by' => $admin->id,
            ]
        );

        // 3. Dua Pendaftar Dummy (Pending) untuk langsung uji fitur persetujuan admin
        User::updateOrCreate(
            ['email' => 'siti@monexia.test'],
            [
                'name' => 'Siti Rahma',
                'password' => Hash::make('user12345'),
                'role' => 'user',
                'status' => 'pending',
                'phone' => '081298765431',
            ]
        );

        User::updateOrCreate(
            ['email' => 'andi@monexia.test'],
            [
                'name' => 'Andi Pratama',
                'password' => Hash::make('user12345'),
                'role' => 'user',
                'status' => 'pending',
                'phone' => '081345678902',
            ]
        );

        // Log aktivitas admin awal
        if (AdminActivityLog::count() === 0) {
            AdminActivityLog::create([
                'admin_id' => $admin->id,
                'target_user_id' => $user->id,
                'action' => 'approve',
                'description' => 'Menyetujui pendaftaran akun Budi Santoso (user@monexia.test).',
            ]);
        }

        // Hindari duplikasi data keuangan jika seeder dijalankan ulang
        if ($user->wallets()->exists()) {
            return;
        }

        // Dompet / Akun
        $bca = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Bank BCA',
            'type' => 'bank',
            'provider_name' => 'BCA',
            'account_last4' => '4821',
            'initial_balance' => 5000000,
            'current_balance' => 5000000,
            'color_hex' => '#A99BE8',
            'icon' => 'landmark',
            'is_primary' => true,
        ]);

        $tunai = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Dompet Tunai',
            'type' => 'cash',
            'provider_name' => 'Tunai',
            'account_last4' => null,
            'initial_balance' => 750000,
            'current_balance' => 750000,
            'color_hex' => '#34D399',
            'icon' => 'banknote',
            'is_primary' => false,
        ]);

        $gopay = Wallet::create([
            'user_id' => $user->id,
            'name' => 'GoPay',
            'type' => 'ewallet',
            'provider_name' => 'GoPay',
            'account_last4' => '7890',
            'initial_balance' => 450000,
            'current_balance' => 450000,
            'color_hex' => '#38BDF8',
            'icon' => 'smartphone',
            'is_primary' => false,
        ]);

        $catMap = Category::where('is_default', true)->get()->keyBy(fn ($c) => $c->type . ':' . $c->name);

        // Helper kecil untuk catat transaksi & update saldo
        $addTx = function (Wallet $wallet, string $type, string $catName, float $amount, Carbon $date, string $title, ?string $notes = null, string $time = '09:30:00') use ($user, $catMap) {
            $category = $catMap->get($type . ':' . $catName);
            Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'category_id' => $category->id,
                'type' => $type,
                'amount' => $amount,
                'transaction_date' => $date->toDateString(),
                'transaction_time' => $time,
                'title' => $title,
                'notes' => $notes,
            ]);

            if ($type === 'income') {
                $wallet->increment('current_balance', $amount);
            } else {
                $wallet->decrement('current_balance', $amount);
            }
        };

        $now = Carbon::now();
        $m2 = $now->copy()->subMonths(2)->startOfMonth();
        $m1 = $now->copy()->subMonth()->startOfMonth();
        $m0 = $now->copy()->startOfMonth();

        // 2 bulan lalu
        $addTx($bca, 'income', 'Gaji', 8500000, $m2->copy()->addDays(0), 'Gaji Bulanan', 'Transfer payroll kantor', '08:00:00');
        $addTx($bca, 'income', 'Freelance & Usaha', 1500000, $m2->copy()->addDays(12), 'Proyek Desain Web', 'Klien UMKM lokal', '14:20:00');
        $addTx($bca, 'expense', 'Tagihan & Utilitas', 950000, $m2->copy()->addDays(4), 'Listrik & Internet Rumah', null, '10:00:00');
        $addTx($tunai, 'expense', 'Makanan & Minuman', 1100000, $m2->copy()->addDays(8), 'Belanja Makan Mingguan', null, '12:30:00');
        $addTx($gopay, 'expense', 'Transportasi', 420000, $m2->copy()->addDays(15), 'Transportasi & BBM', null, '17:45:00');
        $addTx($bca, 'expense', 'Belanja', 850000, $m2->copy()->addDays(18), 'Kebutuhan Rumah Tangga', null, '19:15:00');
        $addTx($gopay, 'expense', 'Hiburan', 300000, $m2->copy()->addDays(22), 'Langganan & Bioskop', null, '20:00:00');

        // 1 bulan lalu
        $addTx($bca, 'income', 'Gaji', 8500000, $m1->copy()->addDays(0), 'Gaji Bulanan', 'Transfer payroll kantor', '08:15:00');
        $addTx($bca, 'income', 'Bonus', 1200000, $m1->copy()->addDays(15), 'Bonus Target Kuartal', null, '15:00:00');
        $addTx($bca, 'expense', 'Tagihan & Utilitas', 980000, $m1->copy()->addDays(3), 'Listrik, Air & WiFi', null, '09:00:00');
        $addTx($tunai, 'expense', 'Makanan & Minuman', 1250000, $m1->copy()->addDays(7), 'Konsumsi Harian', null, '13:00:00');
        $addTx($gopay, 'expense', 'Transportasi', 480000, $m1->copy()->addDays(11), 'Ojek Online & Parkir', null, '18:05:00');
        $addTx($bca, 'expense', 'Kesehatan', 350000, $m1->copy()->addDays(14), 'Check-up & Vitamin', null, '11:20:00');
        $addTx($bca, 'expense', 'Belanja', 1100000, $m1->copy()->addDays(20), 'Baju & Perlengkapan Kerja', null, '16:40:00');
        $addTx($gopay, 'expense', 'Hiburan', 240000, $m1->copy()->addDays(24), 'Streaming & Kopi Akhir Pekan', null, '20:30:00');

        // Bulan ini (pastikan tidak melewati hari ini)
        $safeDay = fn (int $offset) => $m0->copy()->addDays(min($offset, max(0, $now->day - 1)));
        $addTx($bca, 'income', 'Gaji', 8800000, $safeDay(0), 'Gaji Bulanan', 'Payroll bulan ini', '08:00:00');
        $addTx($bca, 'income', 'Freelance & Usaha', 2250000, $safeDay(5), 'Jasa Konsultasi UI/UX', 'DP & pelunasan', '14:10:00');
        $addTx($bca, 'expense', 'Tagihan & Utilitas', 920000, $safeDay(2), 'Listrik & Internet Fiber', null, '10:05:00');
        $addTx($tunai, 'expense', 'Makanan & Minuman', 640000, $safeDay(4), 'Belanja Dapur & Makan Siang', null, '12:45:00');
        $addTx($gopay, 'expense', 'Transportasi', 380000, $safeDay(6), 'BBM & Transportasi Harian', null, '17:30:00');
        $addTx($bca, 'expense', 'Belanja', 920000, $safeDay(8), 'Perlengkapan Rumah', 'Belanja bulanan supermarket', '16:00:00');
        $addTx($gopay, 'expense', 'Hiburan', 165000, $safeDay(10), 'Langganan Musik & Film', null, '21:00:00');
        $addTx($tunai, 'expense', 'Makanan & Minuman', 450000, $safeDay(12), 'Makan Malam Keluarga', null, '19:30:00');
        $addTx($bca, 'expense', 'Pendidikan', 350000, $safeDay(14), 'Kursus Online Laravel', null, '09:40:00');

        // Pindah Dana (BCA -> GoPay & BCA -> Tunai) agar seluruh dompet bersaldo realistis & positif
        $transfers = [
            ['to' => $tunai, 'amount' => 1500000, 'fee' => 0, 'date' => $m2->copy()->addDays(2), 'notes' => 'Tarik tunai awal 2 bulan lalu'],
            ['to' => $gopay, 'amount' => 1000000, 'fee' => 1000, 'date' => $m2->copy()->addDays(3), 'notes' => 'Top up GoPay 2 bulan lalu'],
            ['to' => $tunai, 'amount' => 1500000, 'fee' => 0, 'date' => $m1->copy()->addDays(2), 'notes' => 'Tarik tunai bulan lalu'],
            ['to' => $gopay, 'amount' => 1000000, 'fee' => 1000, 'date' => $m1->copy()->addDays(3), 'notes' => 'Top up GoPay bulan lalu'],
            ['to' => $tunai, 'amount' => 1200000, 'fee' => 0, 'date' => $safeDay(1), 'notes' => 'Tarik tunai ATM untuk pegangan'],
            ['to' => $gopay, 'amount' => 1000000, 'fee' => 1000, 'date' => $safeDay(3), 'notes' => 'Top up GoPay bulanan'],
        ];

        foreach ($transfers as $tr) {
            WalletTransfer::create([
                'user_id' => $user->id,
                'from_wallet_id' => $bca->id,
                'to_wallet_id' => $tr['to']->id,
                'amount' => $tr['amount'],
                'admin_fee' => $tr['fee'],
                'transfer_date' => $tr['date']->toDateString(),
                'notes' => $tr['notes'],
            ]);
            $bca->decrement('current_balance', $tr['amount'] + $tr['fee']);
            $tr['to']->increment('current_balance', $tr['amount']);
        }

        // Target Tabungan
        $goals = [
            [
                'name' => 'Dana Darurat',
                'target_amount' => 15000000,
                'current_amount' => 6500000,
                'deadline' => $now->copy()->addMonths(8)->toDateString(),
                'icon' => 'shield',
                'color_hex' => '#A99BE8',
                'status' => 'active',
                'notes' => 'Target 6 bulan biaya hidup.',
            ],
            [
                'name' => 'Liburan Akhir Tahun',
                'target_amount' => 6000000,
                'current_amount' => 3200000,
                'deadline' => $now->copy()->addMonths(5)->toDateString(),
                'icon' => 'plane',
                'color_hex' => '#38BDF8',
                'status' => 'active',
                'notes' => 'Tiket & penginapan.',
            ],
            [
                'name' => 'Upgrade Laptop Kerja',
                'target_amount' => 12000000,
                'current_amount' => 4500000,
                'deadline' => $now->copy()->addMonths(10)->toDateString(),
                'icon' => 'laptop',
                'color_hex' => '#34D399',
                'status' => 'active',
                'notes' => 'Menunjang pekerjaan freelance.',
            ],
        ];

        foreach ($goals as $g) {
            $goal = SavingGoal::create(array_merge($g, ['user_id' => $user->id]));
            SavingDeposit::create([
                'saving_goal_id' => $goal->id,
                'user_id' => $user->id,
                'wallet_id' => null,
                'direction' => 'deposit',
                'amount' => $g['current_amount'],
                'deposit_date' => $safeDay(2)->toDateString(),
                'notes' => 'Saldo awal tabungan',
            ]);
        }

        // Hutang & Piutang
        $debtPayable = Debt::create([
            'user_id' => $user->id,
            'type' => 'payable',
            'counterparty_name' => 'Bank Mandiri',
            'title' => 'Cicilan Motor',
            'total_amount' => 3000000,
            'paid_amount' => 1200000,
            'start_date' => $m2->toDateString(),
            'due_date' => $now->copy()->addDays(12)->toDateString(),
            'status' => 'partial',
            'notes' => 'Sisa tenor 3 bulan.',
        ]);

        DebtPayment::create([
            'debt_id' => $debtPayable->id,
            'user_id' => $user->id,
            'wallet_id' => null,
            'amount' => 1200000,
            'payment_date' => $m1->copy()->addDays(10)->toDateString(),
            'notes' => 'Pembayaran cicilan sebelumnya',
        ]);

        $debtReceivable = Debt::create([
            'user_id' => $user->id,
            'type' => 'receivable',
            'counterparty_name' => 'Raka Wijaya',
            'title' => 'Pinjaman Talangan Tiket',
            'total_amount' => 1500000,
            'paid_amount' => 500000,
            'start_date' => $m1->copy()->addDays(5)->toDateString(),
            'due_date' => $now->copy()->addDays(20)->toDateString(),
            'status' => 'partial',
            'notes' => 'Janji dibayar bertahap.',
        ]);

        DebtPayment::create([
            'debt_id' => $debtReceivable->id,
            'user_id' => $user->id,
            'wallet_id' => null,
            'amount' => 500000,
            'payment_date' => $safeDay(1)->toDateString(),
            'notes' => 'Cicilan pertama dari Raka',
        ]);

        // Anggaran Bulanan (bulan berjalan)
        $budgets = [
            ['name' => 'Makanan & Minuman', 'limit' => 1300000, 'threshold' => 80], // ~84% warning
            ['name' => 'Belanja', 'limit' => 800000, 'threshold' => 80],            // >100% over
            ['name' => 'Transportasi', 'limit' => 600000, 'threshold' => 80],       // safe
            ['name' => 'Hiburan', 'limit' => 300000, 'threshold' => 80],            // safe
            ['name' => 'Tagihan & Utilitas', 'limit' => 1000000, 'threshold' => 85], // >85% warning
        ];

        foreach ($budgets as $b) {
            $category = $catMap->get('expense:' . $b['name']);
            Budget::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'month' => $now->month,
                'year' => $now->year,
                'limit_amount' => $b['limit'],
                'alert_threshold' => $b['threshold'],
            ]);
        }
    }
}
