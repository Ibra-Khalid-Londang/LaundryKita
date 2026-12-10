<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Transaction extends Model
{
    public const STAGES = [
        'pickup' => 'Menunggu jemput', 'pending' => 'Dalam antrean',
        'processing' => 'Dicuci', 'completed' => 'Siap diambil', 'picked_up' => 'Diserahkan',
    ];

    public const NEXT = ['pending' => 'processing', 'processing' => 'completed', 'completed' => 'picked_up'];

    protected $fillable = [
        'invoice_code', 'customer_id', 'contact_name', 'service_id', 'service_label', 'service_unit',
        'weight', 'price_per_kilo', 'total_price', 'delivery_fee', 'pickup_area', 'pickup_address',
        'status', 'payment_status', 'paid_at',
    ];

    protected function casts(): array
    {
        return ['paid_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (self $order) {
            $order->invoice_code ??= 'LK-'.Str::upper((string) Str::ulid());
        });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function customerName(): string
    {
        return $this->contact_name ?? $this->customer->name;
    }

    public function serviceName(): string
    {
        return $this->service_label ?? $this->service->service_name;
    }

    public function unit(): string
    {
        return $this->service_unit ?? $this->service->unit;
    }

    public static function amount(float $quantity, string $unit, int $rate, int $delivery): int
    {
        if ($unit === 'pcs' && floor($quantity) !== $quantity) {
            throw ValidationException::withMessages(['weight' => 'Layanan per potong memerlukan jumlah bulat.']);
        }
        $amount = (int) round($quantity * $rate) + $delivery;
        if ($amount > 2147483647) {
            throw ValidationException::withMessages(['weight' => 'Total melebihi batas pencatatan per transaksi.']);
        }

        return $amount;
    }

    public function scopePaidBetween(Builder $query, $start, $end): Builder
    {
        // Legacy receipts only recorded an order date.
        return $query->where('payment_status', 'paid')
            ->whereRaw('COALESCE(paid_at, created_at) >= ? AND COALESCE(paid_at, created_at) < ?', [$start, $end]);
    }
}
