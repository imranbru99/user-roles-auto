<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesAutoCrew extends Model
{
    protected $table = 'b0762_crew';

    protected $fillable = ['station_name', 'skill_name', 'emergency_name', 'shift_name', 'hourly_rate', 'hours_week'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
