<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceSetting extends Model
{
    use HasFactory;

    protected $table = 'attendance_settings';

    protected $fillable = [
        'check_in_start',
        'check_in_end',
        'check_out_start',
        'check_out_end',
        'location_latitude',
        'location_longitude',
        'radius_meters',
        'is_active',
    ];

    protected $casts = [
        'check_in_start' => 'datetime',
        'check_in_end' => 'datetime',
        'check_out_start' => 'datetime',
        'check_out_end' => 'datetime',
        'is_active' => 'boolean',
    ];
}