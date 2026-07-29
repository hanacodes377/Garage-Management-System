<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceService extends Model
{
    protected $table = 'invoices_services';
    protected $fillable = [
    'invoice_id',
    'description',
    'amount'
];
 public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
