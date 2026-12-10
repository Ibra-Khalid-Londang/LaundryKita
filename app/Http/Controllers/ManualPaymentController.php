<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ManualPaymentController extends Controller
{
    public function show(Transaction $transaction)
    {
        return view('payment.manual', compact('transaction'));
    }

    public function store(Request $request, Transaction $transaction)
    {
        $request->validate(['proof' => 'required|image|mimes:jpeg,png|max:2048']);
        $path = $request->file('proof')->store('payment_proofs', 'local');
        abort_unless($path, 503, 'Bukti belum berhasil disimpan.');
        try {
            $old = DB::transaction(function () use ($transaction, $path) {
                $order = Transaction::lockForUpdate()->findOrFail($transaction->id);
                if ($order->payment_status === 'paid' || $order->status === 'pickup') {
                    throw ValidationException::withMessages(['proof' => 'Pesanan ini belum atau sudah tidak memerlukan pembayaran.']);
                }
                $old = $order->payment_proof;
                $order->payment_proof = $path;
                $order->save();

                return $old;
            });
        } catch (\Throwable $error) {
            Storage::disk('local')->delete($path);
            throw $error;
        }
        if ($old) {
            Storage::disk('local')->delete($old);
        }

        return back()->with('success', 'Bukti diterima. Petugas akan memeriksa pembayaran.');
    }

    public function proof(Transaction $transaction)
    {
        $path = $transaction->payment_proof;
        abort_unless($path && preg_match('#^payment_proofs/[a-zA-Z0-9._-]+$#D', $path), 404);
        $disk = Storage::disk('local')->exists($path) ? 'local' : 'public';
        abort_unless(Storage::disk($disk)->exists($path), 404);

        return Storage::disk($disk)->response($path, null, ['Cache-Control' => 'private, no-store']);
    }
}
