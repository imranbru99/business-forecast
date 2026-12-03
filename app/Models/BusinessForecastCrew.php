<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessForecastCrew extends Model
{
    protected $table = 'b0949_crew';

    protected $fillable = ['crew_name', 'role_title', 'hourly_rate', 'review_on', 'crew_note', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
