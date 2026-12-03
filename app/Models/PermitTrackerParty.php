<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermitTrackerParty extends Model
{
    protected $table = 'b0267_party';

    protected $fillable = ['account_name', 'contact_name', 'open_balance', 'credit_ok', 'priority_band', 'balance_due'];

    protected $casts = ['open_balance' => 'decimal:2', 'credit_ok' => 'boolean', 'balance_due' => 'decimal:2'];
}
