<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessForecastSupply extends Model
{
    protected $table = 'b0949_supply';

    protected $fillable = ['supplier_name', 'item_name', 'last_cost', 'contact_name', 'contract_until', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
