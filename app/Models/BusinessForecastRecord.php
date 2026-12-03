<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessForecastRecord extends Model
{
    protected $table = 'b0949_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'finished', 'window_end', 'balance_due'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'finished' => 'boolean', 'window_end' => 'datetime', 'balance_due' => 'decimal:2'];
}
