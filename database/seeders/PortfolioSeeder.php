<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\DeliveryArea;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $database = DB::connection()->getDatabaseName();
        if (DB::getDriverName() !== 'sqlite' || basename($database) !== 'laundry-portfolio.sqlite') {
            throw new RuntimeException('Gunakan database demo laundry-portfolio.sqlite melalui scripts/demo.ps1.');
        }

        DB::transaction(function () {
            $this->call(DatabaseSeeder::class);
            if (Transaction::exists()) {
                return;
            }
            $names = ['Nadia Putri', 'Rizki Maulana', 'Ratna Dewi', 'Dimas Arif', 'Intan Lestari', 'Fajar Akbar', 'Sari Aulia', 'Bayu Pratama'];
            $customers = collect($names)->map(fn ($name, $i) => Customer::firstOrCreate(
                ['phone' => '0800000000'.str_pad((string) $i, 2, '0', STR_PAD_LEFT)],
                ['name' => $name, 'address' => 'Jalan Contoh No. '.($i + 1)]
            ));
            $services = Service::orderBy('id')->get();
            $areas = DeliveryArea::orderBy('id')->get();
            $serial = 0;
            for ($age = 29; $age >= 0; $age--) {
                $count = $age === 0 ? 6 : ($age * 11 + intdiv($age, 3)) % 7;
                for ($i = 0; $i < $count; $i++) {
                    $serial++;
                    $customer = $customers[$serial % $customers->count()];
                    $service = $services[$serial % $services->count()];
                    $area = $areas[$serial % $areas->count()];
                    $status = $age > 2 ? 'picked_up' : ['pickup', 'pending', 'processing', 'completed', 'picked_up', 'processing'][$i % 6];
                    $paid = in_array($status, ['completed', 'picked_up']);
                    $quantity = $status === 'pickup' ? 0 : ($service->unit === 'pcs' ? 2 : 2 + $i * .5);
                    $delivery = $serial % 3 !== 0 || $status === 'pickup';
                    $created = today('Asia/Jakarta')->subDays($age)->setTime(8 + $i, 12 + $i);
                    if ($created->isFuture()) {
                        $created = now('Asia/Jakarta')->subMinutes($count - $i);
                    }
                    $created = $created->utc();
                    $order = new Transaction([
                        'invoice_code' => sprintf('LK-%s-%04d', $created->format('ym'), $serial),
                        'customer_id' => $customer->id, 'contact_name' => $customer->name,
                        'service_id' => $service->id, 'service_label' => $service->service_name, 'service_unit' => $service->unit,
                        'pickup_area' => $delivery ? $area->area_name.', '.$area->district : null,
                        'pickup_address' => $delivery ? $customer->address : null,
                        'weight' => $quantity, 'delivery_fee' => $delivery ? $area->price : 0,
                        'price_per_kilo' => $service->price,
                        'total_price' => $quantity ? Transaction::amount($quantity, $service->unit, $service->price, $delivery ? $area->price : 0) : 0,
                        'status' => $status, 'payment_status' => $paid ? 'paid' : 'unpaid',
                        'paid_at' => $paid ? $created : null,
                    ]);
                    $order->created_at = $created;
                    $order->updated_at = $created;
                    $order->save();
                }
            }
        });
    }
}
