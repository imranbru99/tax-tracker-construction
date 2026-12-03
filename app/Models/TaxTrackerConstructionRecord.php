<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerConstructionRecord extends Model
{
    protected $table = 'b0250_record';

    protected $fillable = ['job_code', 'site_name', 'percent_done', 'window_start', 'external_ref', 'sequence_no'];

    protected $casts = ['window_start' => 'datetime'];
}
