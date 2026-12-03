<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleComplianceParty extends Model
{
    protected $table = 'b0792_party';

    protected $fillable = ['account_name', 'contact_name', 'priority_band', 'external_ref', 'renewal_on', 'source_name'];

    protected $casts = ['renewal_on' => 'date'];
}
