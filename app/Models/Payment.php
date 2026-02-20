<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{

protected $fillable = [
    'user_id',
    'date',
    'status',
    'payment_status'
];


    public function booking()
{
    return $this->belongsTo(Booking::class);
}

}
