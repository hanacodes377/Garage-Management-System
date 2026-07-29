<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_no',
        'customer_id',
        'vehicle_id',
        'service_id',
        'subtotal',
        'discount',
        'grand_total',
        'payment_status',
        'paid_amount',
        'due_amount',
        'payment_method',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(vehicle::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function parts()
    {
        return $this->hasMany(InvoicePart::class);
    }

    public function services()
    {
        return $this->hasMany(InvoiceService::class);
    }

    public function invoiceServices()
{
    return $this->hasMany(InvoiceService::class);
}

}
