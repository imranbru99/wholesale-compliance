<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleComplianceSupply extends Model
{
    protected $table = 'b0792_supply';

    protected $fillable = ['sku_code', 'lead_days', 'preferred', 'quality_ok', 'supply_note', 'tax_number'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
