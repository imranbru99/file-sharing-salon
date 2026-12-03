<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingSalonParty extends Model
{
    protected $table = 'b0704_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'priority_band', 'window_end', 'external_ref'];

    protected $casts = ['opened_on' => 'date', 'window_end' => 'datetime'];
}
