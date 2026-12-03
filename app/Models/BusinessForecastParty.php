<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessForecastParty extends Model
{
    protected $table = 'b0949_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'opened_on', 'handler_name', 'source_name'];

    protected $casts = ['opened_on' => 'date'];
}
