<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerConstructionCrew extends Model
{
    protected $table = 'b0250_crew';

    protected $fillable = ['role_title', 'hired_on', 'hours_week', 'crew_note', 'emergency_name', 'language_name'];

    protected $casts = ['hired_on' => 'date'];
}
