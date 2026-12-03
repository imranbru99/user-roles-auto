<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesAutoCash extends Model
{
    protected $table = 'b0762_cash';

    protected $fillable = ['reference_code', 'late_fee', 'money_note', 'issued_on', 'due_on', 'tax_amount'];

    protected $casts = ['late_fee' => 'decimal:2', 'issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
