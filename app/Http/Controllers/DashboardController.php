<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today('Asia/Jakarta');
        $first = $today->copy()->subDays(29);
        $localDay = DB::getDriverName() === 'sqlite'
            ? "DATE(created_at, '+7 hours')"
            : 'DATE(DATE_ADD(created_at, INTERVAL 7 HOUR))';
        $counts = Transaction::where('created_at', '>=', $first->copy()->utc())
            ->selectRaw("$localDay AS day, COUNT(*) AS orders")->groupBy('day')->pluck('orders', 'day');
        $days = collect(range(0, 29))->map(function ($offset) use ($first, $counts) {
            $date = $first->copy()->addDays($offset);

            return ['date' => $date, 'count' => (int) ($counts[$date->toDateString()] ?? 0)];
        });
        $stages = Transaction::selectRaw('status, COUNT(*) AS orders')->groupBy('status')->pluck('orders', 'status');
        $todayIncome = Transaction::paidBetween($today->copy()->utc(), $today->copy()->addDay()->utc())->sum('total_price');
        $recent = Transaction::with('customer', 'service')->latest()->orderByDesc('id')->limit(6)->get();

        return view('dashboard', compact('days', 'stages', 'todayIncome', 'recent'));
    }
}
