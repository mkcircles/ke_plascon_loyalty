<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $with = ['wallet', 'transactor'];

    protected $fillable = [
        'transaction_reference',
        'user_reference',
        'initiator',
        'transaction_type',
        'transaction_amount',
        'transaction_description',
        'transaction_params',
        'transaction_status',
        'reason',
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class, 'user_reference', 'user_reference');
    }

    public function transactor()
    {
        return $this->belongsTo(Wallet::class, 'initiator', 'id');
    }
}
