<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Attendens extends Model
{
    use HasFactory;

    protected $table = 'attendens';

    protected $guarded = [];
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'checkIn_time',
        'checkOut_time',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'checkIn_time' => 'datetime',
        'checkOut_time' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function getCheckInTimeAttribute($value)
    {
        if (!$value) return null;
        return Carbon::parse($value)->timezone('Asia/Jakarta');
    }
    
    public function getCheckOutTimeAttribute($value)
    {
        if (!$value) return null;
        return Carbon::parse($value)->timezone('Asia/Jakarta');
    }
    
    public function getCreatedAtAttribute($value)
    {
        if (!$value) return null;
        return Carbon::parse($value)->timezone('Asia/Jakarta');
    }

    public function getDurationAttribute()
    {
        if (!$this->checkOut) {
            return null;
        }

        $minutes = $this->checkIn_time->diffInMinutes($this->checkOut_time);
        return round($minutes / 60, 1); // dalam jam
    }

}
