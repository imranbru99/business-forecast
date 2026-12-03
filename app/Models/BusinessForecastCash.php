<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessForecastCash extends Model
{
    protected $table = 'b0949_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'tax_amount', 'money_state', 'late_fee'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
