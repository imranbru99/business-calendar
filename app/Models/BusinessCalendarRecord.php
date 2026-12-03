<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCalendarRecord extends Model
{
    protected $table = 'b0938_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'balance_due', 'approved_flag', 'source_name'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'balance_due' => 'decimal:2', 'approved_flag' => 'boolean'];
}
