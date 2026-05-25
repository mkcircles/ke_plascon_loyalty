<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class USSDSessionData extends Model
{
    use HasFactory;

    protected $table = 'ussd_session_data';

protected $fillable = [
        'session_id',
        'phone_number',
        'param_name',
        'param_value',
        'in_selection',
        'response',
        'level',
        'position'
    ];
}
