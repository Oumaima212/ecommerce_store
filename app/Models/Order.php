<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'product_id',
        'phone',
        'first_name',
        'last_name',
        'address',
        'city',
        'quantity',
        'total_price',
        'payment_method'
    ];

    // 🔹 Relation avec produit
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
