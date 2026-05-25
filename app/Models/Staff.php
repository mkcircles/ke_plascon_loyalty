<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;
    protected $with = ['dealer'];

    protected $fillable = [
        'staff_name',
        'phone_number',
        'status',
        'dealer_id',
        'created_by'
    ];

    public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }


}
