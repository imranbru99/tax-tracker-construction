<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerConstructionCash extends Model
{
    protected $table = 'b0250_cash';

    protected $fillable = ['payer_name', 'net_amount', 'money_state', 'chase_on', 'late_fee', 'approved_flag'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
