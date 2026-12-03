<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessMaxDiary extends Model
{
    protected $table = 'b0993_diary';

    protected $fillable = ['entry_title', 'happened_at', 'follow_up_on', 'cost_impact', 'public_flag', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
