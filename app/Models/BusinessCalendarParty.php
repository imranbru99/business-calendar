<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCalendarParty extends Model
{
    protected $table = 'b0938_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'owner_name', 'channel_name', 'balance_due'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
