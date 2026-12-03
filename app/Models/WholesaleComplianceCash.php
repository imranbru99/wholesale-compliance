<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleComplianceCash extends Model
{
    protected $table = 'b0792_cash';

    protected $fillable = ['currency_code', 'late_fee', 'money_note', 'issued_on', 'net_amount', 'paid_amount'];

    protected $casts = ['late_fee' => 'decimal:2', 'issued_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
