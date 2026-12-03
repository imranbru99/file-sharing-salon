<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingSalonCrew extends Model
{
    protected $table = 'b0704_crew';

    protected $fillable = ['role_title', 'phone_no', 'hours_week', 'active_crew', 'station_name', 'badge_code'];

    protected $casts = ['active_crew' => 'boolean'];
}
