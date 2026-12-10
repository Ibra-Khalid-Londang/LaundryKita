<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\DeliveryArea;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class LaundryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private Service $service;

    private DeliveryArea $area;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = Service::create(['service_name' => 'Setrika', 'price' => 5000, 'unit' => 'kg']);
        $this->area = DeliveryArea::forceCreate(['district' => 'Blang Mangat', 'area_name' => 'Punteut', 'price' => 3000]);
    }

    private function pickup(array $overrides = []): Transaction
    {
        $this->post(route('order.store'), array_merge([
            'name' => 'Pelanggan Contoh', 'phone' => '080000000001', 'address' => 'Jalan Contoh 1',
            'service_id' => $this->service->id, 'location_id' => $this->area->id,
        ], $overrides))->assertSessionHasNoErrors()->assertSessionHas('order_code');

        return Transaction::latest('id')->firstOrFail();
    }

    public function test_repeat_customer_keeps_distinct_pickup_addresses_and_agreed_rates(): void
    {
        $first = $this->pickup();
        $this->service->update(['price' => 8000, 'service_name' => 'Setrika premium']);
        $second = $this->pickup(['phone' => '+6280000000001', 'address' => 'Gang Contoh 2', 'name' => 'Nama pemesan lain']);
        $this->assertSame($first->customer_id, $second->customer_id);
        $this->assertNotSame($first->invoice_code, $second->invoice_code);
        $this->assertSame('Jalan Contoh 1', $first->fresh()->pickup_address);
        $this->assertSame('Gang Contoh 2', $second->pickup_address);
        $this->assertSame('Setrika', $first->fresh()->serviceName());
        $this->assertSame(5000, $first->fresh()->price_per_kilo);
        $this->assertSame('Nama pemesan lain', $second->customerName());
        $this->assertSame('Pelanggan Contoh', $second->customer->name);
    }

    public function test_legacy_international_phone_is_reused_for_a_local_pickup(): void
    {
        $customer = Customer::create(['name' => 'Data lama', 'phone' => '+6280000000001']);
        $order = $this->pickup();
        $this->assertSame($customer->id, $order->customer_id);
        $this->assertDatabaseCount('customers', 1);
        $this->actingAs(User::factory()->create())->post(route('customers.store'), [
            'name' => 'Duplikat', 'phone' => '080000000001',
        ])->assertSessionHasErrors('phone');
    }

    public function test_weighing_advances_once_and_payment_records_the_actual_day(): void
    {
        $order = $this->pickup();
        $this->actingAs(User::factory()->create());
        $update = route('transactions.update', $order);
        $weigh = route('transactions.processPickup', $order);
        $this->put($update, ['payment_status' => 'paid'])->assertSessionHasErrors('payment_status');
        $this->put($update, ['status' => 'completed'])->assertSessionHasErrors('status');
        $this->put($weigh, ['weight' => '2.35'])->assertSessionHasNoErrors();
        $this->assertSame(14750, $order->fresh()->total_price);
        $this->put($weigh, ['weight' => 9])->assertSessionHasErrors('weight');
        $this->assertSame(14750, $order->fresh()->total_price);
        foreach (['processing', 'completed', 'picked_up'] as $stage) {
            $this->put($update, ['status' => $stage])->assertSessionHasNoErrors();
            $this->assertSame($stage, $order->fresh()->status);
        }
        $this->travelTo(now()->addDay());
        $this->put($update, ['payment_status' => 'paid'])->assertSessionHasNoErrors();
        $paidAt = $order->fresh()->paid_at;
        $this->travel(2)->days();
        $this->put($update, ['payment_status' => 'paid'])->assertSessionHasNoErrors();
        $this->assertTrue($order->fresh()->paid_at->equalTo($paidAt));
    }

    public function test_invalid_orders_do_not_create_partial_records_and_walk_in_uses_server_pricing(): void
    {
        $this->post(route('order.store'), ['service_id' => 99999])->assertSessionHasErrors(['service_id', 'location_id']);
        $this->assertDatabaseCount('customers', 0);
        $customer = Customer::create(['name' => 'Nara', 'phone' => '080000000002']);
        $this->service->update(['unit' => 'pcs']);
        $this->actingAs(User::factory()->create());
        $input = ['customer_id' => $customer->id, 'service_id' => $this->service->id];
        $this->post(route('transactions.store'), $input + ['weight' => '1.25'])->assertSessionHasErrors('weight');
        $this->post(route('transactions.store'), $input + ['weight' => '-1'])->assertSessionHasErrors('weight');
        $this->assertDatabaseCount('transactions', 0);
        $this->post(route('transactions.store'), $input + ['weight' => 2, 'total_price' => 5, 'invoice_code' => 'CLIENT'])
            ->assertSessionHasNoErrors();
        $order = Transaction::firstOrFail();
        $this->assertNotSame('CLIENT', $order->invoice_code);
        $this->assertSame(10000, $order->total_price);
        $this->delete(route('customers.destroy', $customer))->assertSessionHasErrors('customer');
        $this->delete(route('services.destroy', $this->service))->assertSessionHasErrors('service');
        $this->assertDatabaseCount('transactions', 1);
    }

    public function test_signed_bill_accepts_a_private_receipt_without_settling_the_order(): void
    {
        Storage::fake('local');
        $order = $this->pickup();
        $order->update(['status' => 'pending', 'total_price' => 8000, 'weight' => 1]);
        $signed = URL::temporarySignedRoute('billing.show', now()->addHours(3), ['transaction' => $order]);
        $this->get(route('billing.show', $order))->assertForbidden();
        $this->get($signed)->assertOk();
        $this->post($signed, ['proof' => UploadedFile::fake()->image('bukti.png')])->assertSessionHasNoErrors();
        Storage::disk('local')->assertExists($order->fresh()->payment_proof);
        $this->assertSame('unpaid', $order->fresh()->payment_status);
        $this->get(route('payment.proof', $order))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('payment.proof', $order))->assertOk();
        $this->travel(4)->hours();
        $this->get($signed)->assertForbidden();
    }

    public function test_monthly_report_uses_jakarta_payment_date_and_legacy_fallback(): void
    {
        $order = $this->pickup();
        $order->update(['total_price' => 8000, 'payment_status' => 'paid', 'paid_at' => '2026-12-31 17:05:00']);
        $legacy = $this->pickup();
        $legacy->update(['total_price' => 5000, 'payment_status' => 'paid']);
        $legacy->created_at = '2027-01-02 00:00:00';
        $legacy->save();
        $this->actingAs(User::factory()->create())
            ->get(route('reports.index', ['month' => 1, 'year' => 2027]))
            ->assertOk()->assertViewHas('totalRevenue', 13000);
        $this->get(route('reports.index', ['month' => 12, 'year' => 2026]))->assertViewHas('totalRevenue', 0);
        $this->get(route('reports.export', ['month' => 1, 'year' => 2027]))->assertDownload('LaundryKita-2027-01.pdf');
    }
}
