<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        'booking_date',
        'status',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function payment()
{
    return $this->hasOne(Payment::class);
}


    public function guest()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
