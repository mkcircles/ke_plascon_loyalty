<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OneTimeAuth extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone',
        'otp',
        'status',
        'auth_token',
        'auth_token_expiry',
        'auth_token_status',
    ];
}
