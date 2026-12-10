<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public const ICONS = ['machine' => 'Mesin cuci', 'iron' => 'Setrika', 'suit' => 'Pakaian', 'carpet' => 'Tekstil', 'shoes' => 'Sepatu', 'fast' => 'Ekspres'];

    protected $fillable = ['service_name', 'icon', 'price', 'unit', 'description'];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
