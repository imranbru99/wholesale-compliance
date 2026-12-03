<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleComplianceCrew extends Model
{
    protected $table = 'b0792_crew';

    protected $fillable = ['station_name', 'overtime_ok', 'shift_name', 'hired_on', 'hours_week', 'active_crew'];

    protected $casts = ['overtime_ok' => 'boolean', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
