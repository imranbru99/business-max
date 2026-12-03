<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessMaxCrew extends Model
{
    protected $table = 'b0993_crew';

    protected $fillable = ['crew_name', 'shift_name', 'phone_no', 'hired_on', 'station_name', 'badge_code'];

    protected $casts = ['hired_on' => 'date'];
}
