<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCalendarSupply extends Model
{
    protected $table = 'b0938_supply';

    protected $fillable = ['supplier_name', 'item_name', 'pack_qty', 'preferred', 'contract_until', 'supply_note'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
