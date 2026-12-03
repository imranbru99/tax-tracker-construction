<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerConstructionSupply extends Model
{
    protected $table = 'b0250_supply';

    protected $fillable = ['item_name', 'next_delivery', 'preferred', 'contact_name', 'min_order', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
