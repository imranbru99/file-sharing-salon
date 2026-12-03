<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingSalonRecord extends Model
{
    protected $table = 'b0704_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'opened_on', 'quantity_count', 'tax_amount'];

    protected $casts = ['retail_added' => 'boolean', 'opened_on' => 'date', 'tax_amount' => 'decimal:2'];
}
