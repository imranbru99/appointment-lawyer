<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentLawyerCrew extends Model
{
    protected $table = 'b0604_crew';

    protected $fillable = ['crew_name', 'hired_on', 'active_crew', 'station_name', 'overtime_ok', 'badge_code'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
