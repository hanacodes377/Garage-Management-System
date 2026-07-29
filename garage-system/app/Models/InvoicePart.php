<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoicePart extends Model
{
    protected $table='invoices_parts';

    protected $fillable = [
    'invoice_id',
    'part_name',
    'quantity',
    'unit_price',
    'total'
];
 public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    

}
