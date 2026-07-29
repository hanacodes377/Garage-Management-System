<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
   protected $fillable = [
    'customer_id',
    'vehicle_id',
    'phone',
    'model',
    'year',
    'mileage',
    'service_type',
    'mechanic_id',
    'priority',
    'service_date',
    'complaint',
    'notes',
    'status'
   ];

  public function customer()
  {
    return $this->belongsTo(Customer::class);
  }

  public function vehicle()
  {
    return $this->belongsTo(Vehicle::class);
  }

  public function invoice()
{
    return $this->hasOne(Invoice::class);
}

public function mechanic()
{
    return $this->belongsTo(Mechanic::class);
}


}
