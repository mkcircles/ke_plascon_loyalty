<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dealer extends Model
{
    use HasFactory;

    protected $with = ['wallet', 'subdealers'];

    protected $fillable = [
        'dealer_name',
        'dealer_code',
        'dealer_location',
        'dealer_district',
        'dealer_phone',
        'dealer_email',
        'status',
        'registered_by',
        'category',
        'parent_dealer',
    ];

    public function wallet()
    {
        return $this->hasOne(Wallet::class, 'user_reference', 'id')
            ->where('wallet_category', 'dealer');
    }

    public function parent()
    {
        return $this->belongsTo(Dealer::class, 'parent_dealer', 'id');
    }

    public function subdealers()
    {
        return $this->hasMany(Dealer::class,'parent_dealer', 'id');

    }



    public function staffs()
    {
        return $this->hasMany(Staff::class, 'dealer_id', 'id');
    }


}
