<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentLawyerRecord extends Model
{
    protected $table = 'b0604_record';

    protected $fillable = ['visit_title', 'booked_for', 'visit_fee', 'opened_on', 'billable', 'priority_band'];

    protected $casts = ['booked_for' => 'datetime', 'visit_fee' => 'decimal:2', 'opened_on' => 'date', 'billable' => 'boolean'];
}
