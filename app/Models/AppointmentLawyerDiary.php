<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentLawyerDiary extends Model
{
    protected $table = 'b0604_diary';

    protected $fillable = ['entry_title', 'entry_body', 'severity', 'attachment_ref', 'cost_impact', 'diary_note'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
