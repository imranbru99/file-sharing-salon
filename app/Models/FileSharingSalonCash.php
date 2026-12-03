<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingSalonCash extends Model
{
    protected $table = 'b0704_cash';

    protected $fillable = ['payer_name', 'due_on', 'chase_on', 'currency_code', 'late_fee', 'money_note'];

    protected $casts = ['due_on' => 'date', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
