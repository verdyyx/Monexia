<?php

namespace App\Http\Controllers\User;

use App\Exports\TransactionsReportExport;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->buildReportData($request);

        return view('user.reports.index', $data);
    }

    public function exportPdf(Request $request): Response
    {
        $data = $this->buildReportData($request, paginate: false);
        $data['user'] = $request->user();
        $data['generatedAt'] = now();

        $filename = 'laporan-monexia-' . $data['dateFrom'] . '-sd-' . $data['dateTo'] . '.pdf';

        return Pdf::loadView('user.reports.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->download($filename);
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $data = $this->buildReportData($request, paginate: false);
        $filename = 'laporan-monexia-' . $data['dateFrom'] . '-sd-' . $data['dateTo'] . '.xlsx';

        return Excel::download(
            new TransactionsReportExport($data['transactions']),
            $filename
        );
    }

    private function buildReportData(Request $request, bool $paginate = true): array
    {
        $user = $request->user();

        $dateFrom = $request->query('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->query('date_to', now()->endOfMonth()->toDateString());

        try {
            $fromCarbon = Carbon::parse($dateFrom);
            $toCarbon = Carbon::parse($dateTo);
            if ($fromCarbon->gt($toCarbon)) {
                [$fromCarbon, $toCarbon] = [$toCarbon, $fromCarbon];
            }
            $dateFrom = $fromCarbon->toDateString();
            $dateTo = $toCarbon->toDateString();
        } catch (\Throwable) {
            $dateFrom = now()->startOfMonth()->toDateString();
            $dateTo = now()->endOfMonth()->toDateString();
        }

        $type = (string) $request->query('type', 'all');
        if (! in_array($type, ['all', 'income', 'expense'], true)) {
            $type = 'all';
        }

        $walletId = $request->query('wallet_id');
        $categoryId = $request->query('category_id');

        $query = Transaction::where('user_id', $user->id)
            ->whereBetween('transaction_date', [$dateFrom, $dateTo])
            ->when($type !== 'all', fn ($q) => $q->where('type', $type))
            ->when($walletId, fn ($q) => $q->where('wallet_id', $walletId))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId));

        $totalIncome = (float) (clone $query)->where('type', 'income')->sum('amount');
        $totalExpense = (float) (clone $query)->where('type', 'expense')->sum('amount');
        $netAmount = $totalIncome - $totalExpense;
        $totalCount = (clone $query)->count();

        $orderedQuery = $query
            ->with(['wallet:id,name,type', 'category:id,name,color_hex'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('transaction_time')
            ->orderByDesc('id');

        $transactions = $paginate
            ? $orderedQuery->paginate(15)->withQueryString()
            : $orderedQuery->get();

        $wallets = $user->wallets()->orderByDesc('is_primary')->orderBy('name')->get();
        $categories = Category::accessibleBy($user->id)->orderBy('type')->orderBy('name')->get();

        return compact(
            'transactions',
            'wallets',
            'categories',
            'dateFrom',
            'dateTo',
            'type',
            'walletId',
            'categoryId',
            'totalIncome',
            'totalExpense',
            'netAmount',
            'totalCount'
        );
    }
}
