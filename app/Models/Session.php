<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'service_code',
        'phone_number',
        'service_name',
        'text',
        'data',
        'status',
    ];
}
