<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesAutoRecord extends Model
{
    protected $table = 'b0762_record';

    protected $fillable = ['job_card', 'plate_no', 'due_on', 'money_amount', 'tax_amount', 'balance_due'];

    protected $casts = ['due_on' => 'date', 'money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
