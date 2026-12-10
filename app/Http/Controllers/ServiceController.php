<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        return view('services.index', ['services' => Service::withCount('transactions')->orderBy('price')->get()]);
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'service_name' => 'required|string|max:120', 'icon' => ['required', Rule::in(array_keys(Service::ICONS))],
            'price' => 'required|integer|min:1|max:100000000', 'unit' => 'required|in:kg,pcs,meter',
            'description' => 'nullable|string|max:500',
        ]);
    }

    public function create()
    {
        return view('services.form', ['service' => new Service]);
    }

    public function edit(Service $service)
    {
        return view('services.form', compact('service'));
    }

    public function store(Request $request)
    {
        Service::create($this->data($request));

        return to_route('services.index')->with('success', 'Layanan ditambahkan.');
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->data($request));

        return to_route('services.index')->with('success', 'Layanan diperbarui.');
    }

    public function destroy(Service $service)
    {
        return DB::transaction(function () use ($service) {
            $service = Service::lockForUpdate()->findOrFail($service->id);
            if ($service->transactions()->exists()) {
                return back()->withErrors(['service' => 'Layanan masih terhubung dengan riwayat pesanan.']);
            }
            $service->delete();

            return to_route('services.index')->with('success', 'Layanan dihapus.');
        });
    }
}
