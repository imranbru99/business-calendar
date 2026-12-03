<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCalendarCrew extends Model
{
    protected $table = 'b0938_crew';

    protected $fillable = ['crew_name', 'role_title', 'hourly_rate', 'phone_no', 'active_crew', 'skill_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
