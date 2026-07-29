<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;

class Vehicle extends Model
{
    protected $fillable = [
        'customer_id',
        'vehicle_number',
        'engine_number',
        'brand',
        'model',
        'chassis_number',
        'contact_name',
        'contact_phone',
        'relationship',
    ];

    


    protected $guarded = [];
    public function customer()
{
    return $this->belongsTo(Customer::class);
}

public function services(){
        return $this->hasMany(Service::class);
    }
    
    public function invoices()
{
    return $this->hasMany(Invoice::class);
}
}

