<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'message',
        'to',
        'in_message_id',
        'status',
        'processed_at'
    ];
}
