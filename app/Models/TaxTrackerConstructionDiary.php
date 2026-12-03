<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerConstructionDiary extends Model
{
    protected $table = 'b0250_diary';

    protected $fillable = ['witness_name', 'cost_impact', 'public_flag', 'happened_on', 'entry_body', 'severity'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}
