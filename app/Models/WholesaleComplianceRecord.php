<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleComplianceRecord extends Model
{
    protected $table = 'b0792_record';

    protected $fillable = ['control_name', 'rule_ref', 'finding_count', 'window_end', 'approved_flag', 'source_name'];

    protected $casts = ['window_end' => 'datetime', 'approved_flag' => 'boolean'];
}
