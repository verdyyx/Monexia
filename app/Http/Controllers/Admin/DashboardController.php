<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => User::where('role', 'user')->count(),
            'pending' => User::where('role', 'user')->where('status', 'pending')->count(),
            'active' => User::where('role', 'user')->where('status', 'active')->count(),
            'inactive' => User::where('role', 'user')->where('status', 'inactive')->count(),
            'rejected' => User::where('role', 'user')->where('status', 'rejected')->count(),
        ];

        $pendingUsers = User::where('role', 'user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get(['id', 'name', 'email', 'phone', 'status', 'created_at']);

        $recentLogs = AdminActivityLog::with(['admin:id,name', 'targetUser:id,name,email'])
            ->latest()
            ->take(8)
            ->get();

        $latestUsers = User::where('role', 'user')
            ->latest()
            ->take(5)
            ->get(['id', 'name', 'email', 'status', 'created_at']);

        return view('admin.dashboard', compact('stats', 'pendingUsers', 'recentLogs', 'latestUsers'));
    }
}
