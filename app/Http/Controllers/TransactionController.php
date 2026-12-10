<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    private const QUANTITY = 'required|numeric|decimal:0,2|min:0.01|max:99999';

    public function create()
    {
        return view('transactions.create', [
            'customers' => Customer::orderBy('name')->get(),
            'services' => Service::orderBy('service_name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|integer|exists:customers,id',
            'service_id' => 'required|integer|exists:services,id',
            'weight' => self::QUANTITY,
        ]);
        $order = DB::transaction(function () use ($data) {
            $customer = Customer::findOrFail($data['customer_id']);
            $service = Service::findOrFail($data['service_id']);

            return Transaction::create([
                'customer_id' => $customer->id, 'contact_name' => $customer->name,
                'service_id' => $service->id, 'service_label' => $service->service_name, 'service_unit' => $service->unit,
                'weight' => $data['weight'], 'price_per_kilo' => $service->price,
                'total_price' => Transaction::amount((float) $data['weight'], $service->unit, $service->price, 0),
                'status' => 'pending', 'payment_status' => 'unpaid',
            ]);
        });

        return to_route('transactions.show', $order)->with('success', 'Pesanan loket dicatat.');
    }

    public function index(Request $request)
    {
        $data = $request->validate(['q' => 'nullable|string|max:120', 'status' => ['nullable', Rule::in(array_keys(Transaction::STAGES))]]);
        $transactions = Transaction::with('customer', 'service')
            ->when($data['status'] ?? null, fn ($query, $stage) => $query->where('status', $stage))
            ->when($data['q'] ?? null, function ($query, $term) {
                $query->where(function ($query) use ($term) {
                    $like = '%'.$term.'%';
                    $query->where('invoice_code', 'like', $like)->orWhere('contact_name', 'like', $like)
                        ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', $like));
                });
            })->latest()->orderByDesc('id')->paginate(12)->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        return view('transactions.show', compact('transaction'));
    }

    public function print(Transaction $transaction)
    {
        return view('transactions.print', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $data = $request->validate([
            'payment_status' => 'required_without:status|prohibits:status|in:paid',
            'status' => ['required_without:payment_status', Rule::in(array_values(Transaction::NEXT))],
        ]);
        DB::transaction(function () use ($transaction, $data) {
            $order = Transaction::lockForUpdate()->findOrFail($transaction->id);
            if (isset($data['payment_status'])) {
                if ($order->status === 'pickup') {
                    throw ValidationException::withMessages(['payment_status' => 'Timbang cucian sebelum mencatat pembayaran.']);
                }
                if ($order->payment_status !== 'paid') {
                    $order->update(['payment_status' => 'paid', 'paid_at' => now()]);
                }

                return;
            }
            if ((Transaction::NEXT[$order->status] ?? null) !== $data['status']) {
                throw ValidationException::withMessages(['status' => 'Tahap pesanan telah berubah. Periksa kembali statusnya.']);
            }
            $order->update(['status' => $data['status']]);
        }, 3);

        return back()->with('success', 'Pesanan diperbarui.');
    }

    public function pickups()
    {
        $transactions = Transaction::with('customer', 'service')->where('status', 'pickup')
            ->oldest()->orderBy('id')->paginate(12);

        return view('transactions.pickups', compact('transactions'));
    }

    public function processPickup(Request $request, Transaction $transaction)
    {
        $data = $request->validate(['weight' => self::QUANTITY]);
        DB::transaction(function () use ($transaction, $data) {
            $order = Transaction::lockForUpdate()->findOrFail($transaction->id);
            if ($order->status !== 'pickup') {
                throw ValidationException::withMessages(['weight' => 'Pesanan ini sudah ditimbang.']);
            }
            $order->update([
                'weight' => $data['weight'], 'status' => 'pending',
                'total_price' => Transaction::amount((float) $data['weight'], $order->unit(), $order->price_per_kilo, $order->delivery_fee),
            ]);
        }, 3);

        return to_route('transactions.show', $transaction)->with('success', 'Hasil timbang disimpan. Cucian masuk antrean.');
    }
}
