<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $term = $request->validate(['q' => 'nullable|string|max:120'])['q'] ?? '';
        $customers = Customer::withCount('transactions')->when($term, fn ($q) => $q->where('name', 'like', '%'.$term.'%')->orWhere('phone', 'like', '%'.$term.'%'))
            ->orderBy('name')->paginate(18)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    private function data(Request $request, ?Customer $customer = null): array
    {
        if (is_string($request->phone)) {
            $request->merge(['phone' => Customer::localPhone($request->phone)]);
        }

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => ['required', 'string', 'regex:/^0[0-9]{8,13}$/', Rule::unique('customers')->ignore($customer)],
            'address' => 'nullable|string|max:500',
        ]);
        if (Customer::matchingPhone($data['phone'])->when($customer, fn ($query) => $query->whereKeyNot($customer->id))->exists()) {
            throw ValidationException::withMessages(['phone' => 'Nomor telepon sudah terdaftar.']);
        }

        return $data;
    }

    public function create()
    {
        return view('customers.form', ['customer' => new Customer]);
    }

    public function edit(Customer $customer)
    {
        return view('customers.form', compact('customer'));
    }

    public function store(Request $request)
    {
        Customer::create($this->data($request));

        return to_route('customers.index')->with('success', 'Pelanggan ditambahkan.');
    }

    public function update(Request $request, Customer $customer)
    {
        $customer->update($this->data($request, $customer));

        return to_route('customers.index')->with('success', 'Data pelanggan diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        return DB::transaction(function () use ($customer) {
            $customer = Customer::lockForUpdate()->findOrFail($customer->id);
            if ($customer->transactions()->exists()) {
                return back()->withErrors(['customer' => 'Pelanggan masih terhubung dengan riwayat pesanan.']);
            }
            $customer->delete();

            return to_route('customers.index')->with('success', 'Pelanggan dihapus.');
        });
    }
}
