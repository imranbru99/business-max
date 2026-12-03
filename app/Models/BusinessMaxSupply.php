<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessMaxSupply extends Model
{
    protected $table = 'b0993_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'contract_until', 'warehouse_name', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
