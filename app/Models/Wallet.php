<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;



    protected $fillable = [
        'user_reference',
        'wallet_category',
        'wallet_identifier',
        'wallet_balance',
        'accessible_balance',
        'status',
    ];

    public function user()
    {
        //Check if the user is a dealer or customer
        if($this->wallet_category == 'dealer'){
            return $this->belongsTo(Dealer::class, 'wallet_identifier', 'dealer_phone');
        }
        elseif ($this->wallet_category == 'customer'){
            return $this->belongsTo(Customer::class, 'user_reference', 'id');
        }
        elseif ($this->wallet_category == 'staff'){
            return $this->belongsTo(Staff::class, 'user_reference', 'id');
        }
        return $this->belongsTo(User::class, 'user_reference', 'id');
    }


}
