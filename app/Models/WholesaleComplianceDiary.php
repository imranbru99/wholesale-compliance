<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleComplianceDiary extends Model
{
    protected $table = 'b0792_diary';

    protected $fillable = ['next_step', 'diary_note', 'happened_at', 'closed_flag', 'entry_body', 'cost_impact'];

    protected $casts = ['happened_at' => 'datetime', 'closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
