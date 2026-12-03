<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentLawyerSupply extends Model
{
    protected $table = 'b0604_supply';

    protected $fillable = ['supplier_name', 'next_delivery', 'preferred', 'contact_name', 'warehouse_name', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
