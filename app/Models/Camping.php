<?php

namespace App\Models;

use App\Models\BookingDetail;
use Illuminate\Database\Eloquent\Model;

class Camping extends Model
{
    protected $guarded = ['id'];

    public function bookingDetails()
    {
        return $this->hasMany(BookingDetail::class);
    }
}
