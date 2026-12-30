<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $action = (string) $request->query('action', 'all');
        $allowed = ['all', 'approve', 'reject', 'edit_user', 'activate', 'deactivate', 'reset_password', 'delete_user'];

        if (! in_array($action, $allowed, true)) {
            $action = 'all';
        }

        $logs = AdminActivityLog::with(['admin:id,name', 'targetUser:id,name,email'])
            ->when($action !== 'all', fn ($q) => $q->where('action', $action))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.logs.index', compact('logs', 'action'));
    }
}
