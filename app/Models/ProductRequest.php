<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductRequest extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'status',
        'notes',
        'requested_quantity',
        'requested_product_name',
        'requested_product_description',
    ];

    protected $casts = [
        'requested_quantity' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
