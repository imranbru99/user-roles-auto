<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesAutoDiary extends Model
{
    protected $table = 'b0762_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'severity', 'next_step', 'diary_note', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'happened_at' => 'datetime'];
}
