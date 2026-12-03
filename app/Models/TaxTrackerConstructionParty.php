<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerConstructionParty extends Model
{
    protected $table = 'b0250_party';

    protected $fillable = ['account_name', 'contact_name', 'open_balance', 'since_on', 'account_note', 'sequence_no'];

    protected $casts = ['open_balance' => 'decimal:2', 'since_on' => 'date'];
}
