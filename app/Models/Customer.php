<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $with = ['isTrained', 'wallet'];

    use HasFactory;

    protected $hidden = [
        'password'
    ];

    protected $fillable = [
        'name',
        'msisdn',
        'location',
        'district',
        'group',
        'password',
        'status',
        'approved_by',
        'otp'
    ];



    //Check if user phone exists in Trained table
    public function isTrained()
    {
        return $this->belongsTo(Trained::class, 'msisdn', 'phone');
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class, 'user_reference', 'id')
            ->where('wallet_category', 'customer');
    }
    public function events()
    {
        return $this->belongsToMany(Event::class, 'event_attendances')
            ->withPivot('status', 'created_at')
            ->withTimestamps();
    }
}
