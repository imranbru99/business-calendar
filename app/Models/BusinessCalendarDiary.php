<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCalendarDiary extends Model
{
    protected $table = 'b0938_diary';

    protected $fillable = ['entry_title', 'happened_on', 'location_name', 'closed_flag', 'witness_name', 'cost_impact'];

    protected $casts = ['happened_on' => 'date', 'closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
