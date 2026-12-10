<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'phone', 'address'];

    public static function localPhone(string $number): string
    {
        return preg_replace('/^(?:[+]62|62)/', '0', $number);
    }

    public static function matchingPhone(string $number): Builder
    {
        $local = static::localPhone($number);
        $international = '62'.substr($local, 1);

        return static::whereIn('phone', [$local, $international, '+'.$international]);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
