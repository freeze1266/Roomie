<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['pg_id', 'room_number', 'capacity', 'occupied', 'rent'];

    public function pg()
    {
        return $this->belongsTo(PG::class);
    }

    public function tenants()
    {
        return $this->hasMany(Tenant::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
