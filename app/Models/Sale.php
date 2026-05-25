<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $with = ['dealer', 'user'];

    protected $fillable = [
        'dealer_id',
        'invoice_number',
        'transaction_amount',
        'points_awarded',
        'transaction_date',
        'awarded_by',
    ];

    public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'awarded_by', 'id');
    }
}
