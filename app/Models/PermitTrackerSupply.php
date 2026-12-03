<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermitTrackerSupply extends Model
{
    protected $table = 'b0267_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'last_cost', 'lead_days', 'warehouse_name', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
