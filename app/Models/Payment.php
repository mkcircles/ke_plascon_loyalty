<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $with = ['customer'];

    protected $fillable = [
        'phone',
        'amount',
        'status',
        'transaction_id',
        'description',
        'provider',
        'provider_ref_id',
        'provider_reason',
        'provider_transaction_time',
    ];

    //Payment belongs to a customer
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'phone', 'msisdn');
    }
}
