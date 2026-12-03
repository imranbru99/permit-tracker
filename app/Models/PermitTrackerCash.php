<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermitTrackerCash extends Model
{
    protected $table = 'b0267_cash';

    protected $fillable = ['payer_name', 'paid_amount', 'method_name', 'reference_code', 'currency_code', 'approved_flag'];

    protected $casts = ['paid_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
