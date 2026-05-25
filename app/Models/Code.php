<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Code extends Model
{
    use HasFactory;

    protected $with = ['product'];

    protected $fillable = [
        'code',
        'product_id',
        'points',
        'status',
        'redeemed_at',
        'redeemed_by'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class,'redeemed_by');
    }
}
