<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessForecastDiary extends Model
{
    protected $table = 'b0949_diary';

    protected $fillable = ['entry_title', 'happened_on', 'follow_up_on', 'severity', 'next_step', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date'];
}
