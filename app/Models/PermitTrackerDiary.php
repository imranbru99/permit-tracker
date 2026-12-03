<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermitTrackerDiary extends Model
{
    protected $table = 'b0267_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'closed_flag', 'entry_body', 'diary_note', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'happened_at' => 'datetime'];
}
