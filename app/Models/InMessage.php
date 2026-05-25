<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'message',
        'from',
        'link_id',
        'status',
        'processed_at',

    ];
}
