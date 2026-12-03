<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentLawyerCash extends Model
{
    protected $table = 'b0604_cash';

    protected $fillable = ['money_title', 'net_amount', 'money_state', 'late_fee', 'approved_flag', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
