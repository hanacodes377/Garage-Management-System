<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
     protected $fillable = [
        'customer_name',
        'phone',
        'email',
        'vehicle_number',
        'service_type',
        'preferred_date',
        'preferred_time',
        'notes',
        'status',
        'token',
        'reason',
        'cancelled_at'
     ];

      protected $casts = [

        'cancelled_at'=>'datetime'

    ];
}
