<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DeliveryArea;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FrontOrderController extends Controller
{
    public function index()
    {
        $areas = DeliveryArea::orderBy('district')->orderBy('area_name')->get();
        $services = Service::orderBy('price')->orderBy('id')->get();

        return view('landing', compact('areas', 'services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => ['required', 'string', 'regex:/^(?:0|[+]62|62)[0-9]{8,13}$/', 'max:15'],
            'service_id' => 'required|integer|exists:services,id',
            'location_id' => 'required|integer|exists:delivery_areas,id',
            'address' => 'required|string|max:500',
        ]);
        $order = DB::transaction(function () use ($data) {
            $service = Service::findOrFail($data['service_id']);
            $area = DeliveryArea::findOrFail($data['location_id']);
            $phone = Customer::localPhone($data['phone']);
            $customer = Customer::matchingPhone($phone)->orderBy('id')->first()
                ?? Customer::firstOrCreate(['phone' => $phone], ['name' => $data['name'], 'address' => $data['address']]);

            return Transaction::create([
                'customer_id' => $customer->id, 'contact_name' => $data['name'],
                'service_id' => $service->id, 'service_label' => $service->service_name, 'service_unit' => $service->unit,
                'pickup_area' => $area->area_name.', '.$area->district, 'pickup_address' => $data['address'],
                'price_per_kilo' => $service->price, 'delivery_fee' => $area->price,
                'weight' => 0, 'total_price' => 0, 'status' => 'pickup', 'payment_status' => 'unpaid',
            ]);
        }, 3);

        return redirect()->to(route('landing').'#pesan')->with('order_code', $order->invoice_code);
    }
}
