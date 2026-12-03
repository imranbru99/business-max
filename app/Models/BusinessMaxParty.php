<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessMaxParty extends Model
{
    protected $table = 'b0993_party';

    protected $fillable = ['account_name', 'phone_no', 'open_balance', 'since_on', 'account_note', 'reference_code'];

    protected $casts = ['open_balance' => 'decimal:2', 'since_on' => 'date'];
}
