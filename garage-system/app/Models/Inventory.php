<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = [

        'part_name',
        'category_id',
        'stock',
        'unit_price',
        'supplier',
        'purchase_date'

    ];

    public function category()
{
    return $this->belongsTo(Category::class);
}
}
