<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesAutoSupply extends Model
{
    protected $table = 'b0762_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'contact_name', 'contract_until', 'supply_note', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
