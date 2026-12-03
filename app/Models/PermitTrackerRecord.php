<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermitTrackerRecord extends Model
{
    protected $table = 'b0267_record';

    protected $fillable = ['job_code', 'site_name', 'cost_to_date', 'report_on', 'window_end', 'external_ref'];

    protected $casts = ['cost_to_date' => 'decimal:2', 'report_on' => 'date', 'window_end' => 'datetime'];
}
