<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessMaxRecord extends Model
{
    protected $table = 'b0993_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'channel_name', 'money_amount', 'tax_amount'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
