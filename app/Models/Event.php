<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'venue', 'start_date', 'end_date', 'status'];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function attendees()
    {
        return $this->belongsToMany(Customer::class, 'event_attendances')
            ->withPivot('status', 'created_at')
            ->orderByPivot('created_at', 'desc')
            ->withTimestamps();
    }
}
