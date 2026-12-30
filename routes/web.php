<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\User\AnalysisController;
use App\Http\Controllers\User\BudgetController;
use App\Http\Controllers\User\CategoryController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\DebtController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\User\ReportController;
use App\Http\Controllers\User\SavingGoalController;
use App\Http\Controllers\User\TransactionController;
use App\Http\Controllers\User\WalletController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing');

/*
|--------------------------------------------------------------------------
| Autentikasi (Satu Form Login -> Redirect Sesuai Role)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Area Admin — HANYA manajemen pendaftar & akun user (tanpa data keuangan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active.user', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/registrations', [RegistrationController::class, 'index'])->name('registrations.index');
        Route::patch('/registrations/{user}/approve', [RegistrationController::class, 'approve'])->name('registrations.approve');
        Route::patch('/registrations/{user}/reject', [RegistrationController::class, 'reject'])->name('registrations.reject');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::patch('/users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])->name('users.reset-password');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs.index');

        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile');
        Route::put('/profile', [AdminProfileController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
    });

/*
|--------------------------------------------------------------------------
| Area User — Keuangan Pribadi (Tahap 3: Dashboard, Dompet, Kategori, Transaksi, Profil)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active.user', 'role:user'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Dompet & Pindah Dana
    Route::get('/dompet', [WalletController::class, 'index'])->name('wallets.index');
    Route::post('/dompet', [WalletController::class, 'store'])->name('wallets.store');
    Route::put('/dompet/{wallet}', [WalletController::class, 'update'])->name('wallets.update');
    Route::delete('/dompet/{wallet}', [WalletController::class, 'destroy'])->name('wallets.destroy');
    Route::post('/dompet/transfer', [WalletController::class, 'transfer'])->name('wallets.transfer');
    Route::delete('/dompet/transfer/{transfer}', [WalletController::class, 'destroyTransfer'])->name('wallets.transfers.destroy');

    // Kategori
    Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Transaksi
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transaksi/tambah', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transaksi', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transaksi/{transaction}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/transaksi/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/transaksi/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

    // Target Tabungan
    Route::get('/tabungan', [SavingGoalController::class, 'index'])->name('savings.index');
    Route::post('/tabungan', [SavingGoalController::class, 'store'])->name('savings.store');
    Route::get('/tabungan/{savingGoal}', [SavingGoalController::class, 'show'])->name('savings.show');
    Route::put('/tabungan/{savingGoal}', [SavingGoalController::class, 'update'])->name('savings.update');
    Route::delete('/tabungan/{savingGoal}', [SavingGoalController::class, 'destroy'])->name('savings.destroy');
    Route::post('/tabungan/{savingGoal}/setoran', [SavingGoalController::class, 'storeDeposit'])->name('savings.deposits.store');
    Route::delete('/tabungan/{savingGoal}/setoran/{deposit}', [SavingGoalController::class, 'destroyDeposit'])->name('savings.deposits.destroy');

    // Hutang & Piutang
    Route::get('/hutang', [DebtController::class, 'index'])->name('debts.index');
    Route::post('/hutang', [DebtController::class, 'store'])->name('debts.store');
    Route::get('/hutang/{debt}', [DebtController::class, 'show'])->name('debts.show');
    Route::put('/hutang/{debt}', [DebtController::class, 'update'])->name('debts.update');
    Route::delete('/hutang/{debt}', [DebtController::class, 'destroy'])->name('debts.destroy');
    Route::post('/hutang/{debt}/cicilan', [DebtController::class, 'storePayment'])->name('debts.payments.store');
    Route::delete('/hutang/{debt}/cicilan/{payment}', [DebtController::class, 'destroyPayment'])->name('debts.payments.destroy');

    // Anggaran Bulanan
    Route::get('/anggaran', [BudgetController::class, 'index'])->name('budgets.index');
    Route::post('/anggaran', [BudgetController::class, 'store'])->name('budgets.store');
    Route::post('/anggaran/salin-bulan-lalu', [BudgetController::class, 'copyFromPreviousMonth'])->name('budgets.copy-prev');
    Route::put('/anggaran/{budget}', [BudgetController::class, 'update'])->name('budgets.update');
    Route::delete('/anggaran/{budget}', [BudgetController::class, 'destroy'])->name('budgets.destroy');

    // Analisis & Laporan
    Route::get('/analisis', [AnalysisController::class, 'index'])->name('analysis.index');
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/laporan/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');

    // Profil & Password
    Route::get('/profil', [UserProfileController::class, 'edit'])->name('profile');
    Route::put('/profil', [UserProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profil/password', [UserProfileController::class, 'updatePassword'])->name('profile.password');
});
