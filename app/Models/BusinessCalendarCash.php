<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCalendarCash extends Model
{
    protected $table = 'b0938_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'paid_amount', 'money_state', 'chase_on'];

    protected $casts = ['issued_on' => 'date', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
