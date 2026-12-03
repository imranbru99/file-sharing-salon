<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingSalonSupply extends Model
{
    protected $table = 'b0704_supply';

    protected $fillable = ['item_name', 'last_cost', 'preferred', 'quality_ok', 'supply_note', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
