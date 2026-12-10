<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\CarbonImmutable;
use Dompdf\Dompdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function report(Request $request): array
    {
        $data = $request->validate(['month' => 'nullable|integer|between:1,12', 'year' => 'nullable|integer|between:2000,2100']);
        $month = (int) ($data['month'] ?? now('Asia/Jakarta')->month);
        $year = (int) ($data['year'] ?? now('Asia/Jakarta')->year);
        $start = CarbonImmutable::create($year, $month, 1, 0, 0, 0, 'Asia/Jakarta');
        $transactions = Transaction::with('service', 'customer')->paidBetween($start->utc(), $start->addMonth()->utc())
            ->orderByRaw('COALESCE(paid_at, created_at) DESC')->orderByDesc('id')->get();
        $totalRevenue = $transactions->sum('total_price');
        $totalDeliveryFee = $transactions->sum('delivery_fee');
        $topService = Transaction::with('service')
            ->where('created_at', '>=', $start->utc())->where('created_at', '<', $start->addMonth()->utc())
            ->select('service_id')->selectRaw('COUNT(*) AS orders')->groupBy('service_id')
            ->orderByDesc('orders')->orderBy('service_id')->first();

        return compact('month', 'year', 'start', 'transactions', 'totalRevenue', 'totalDeliveryFee', 'topService');
    }

    public function index(Request $request)
    {
        return view('reports.index', $this->report($request));
    }

    public function exportPdf(Request $request)
    {
        $report = $this->report($request);
        $pdf = new Dompdf;
        $pdf->loadHtml(view('reports.pdf', $report)->render(), 'UTF-8');
        $pdf->setPaper('A4');
        $pdf->render();
        $filename = sprintf('LaundryKita-%04d-%02d.pdf', $report['year'], $report['month']);

        return response()->streamDownload(fn () => print ($pdf->output()), $filename, ['Content-Type' => 'application/pdf']);
    }
}
