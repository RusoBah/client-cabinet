<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'numbers',
        'processing_status',
        'currnecy',
        'payer_name',
        'payer_inn',
        'payer_kpp',
        'payer_address',
        'payer_email',
    ];

     public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class)->orderBy('position');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
