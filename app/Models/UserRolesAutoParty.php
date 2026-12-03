<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRolesAutoParty extends Model
{
    protected $table = 'b0762_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'window_end', 'condition_note', 'renewal_on'];

    protected $casts = ['due_on' => 'date', 'window_end' => 'datetime', 'renewal_on' => 'date'];
}
