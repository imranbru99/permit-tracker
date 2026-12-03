<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermitTrackerCrew extends Model
{
    protected $table = 'b0267_crew';

    protected $fillable = ['role_title', 'active_crew', 'skill_name', 'review_on', 'overtime_ok', 'crew_note'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
