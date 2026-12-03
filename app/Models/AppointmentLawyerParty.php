<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentLawyerParty extends Model
{
    protected $table = 'b0604_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'opened_on', 'approved_flag', 'source_name'];

    protected $casts = ['opened_on' => 'date', 'approved_flag' => 'boolean'];
}
