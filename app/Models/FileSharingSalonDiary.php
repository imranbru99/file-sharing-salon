<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingSalonDiary extends Model
{
    protected $table = 'b0704_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'public_flag', 'happened_on', 'follow_up_on', 'closed_flag'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
