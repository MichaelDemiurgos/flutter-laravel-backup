<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    protected $fillable = [
        'name',
        'foto_lapangan',
        'type',
        'location_type',
        'price',
        'capacity',
        'status',
        'description',
    ];

    protected $appends = ['gambar'];

    public function getGambarAttribute()
    {
        if (!$this->foto_lapangan) {
            return 'https://via.placeholder.com/80x80?text=No+Image';
        }

        if (filter_var($this->foto_lapangan, FILTER_VALIDATE_URL)) {
            return $this->foto_lapangan;
        }

        return url('api/image-proxy/' . $this->foto_lapangan);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function slots()
    {
        return $this->hasMany(Slot::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
