<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $table = 'staff';

    protected $fillable = [
        'user_id',
        'nip',
        'full_name',
        'gender',
        'phone',
        'address',
        'position',
        'photo',
    ];

    /**
     * Get the user that owns the staff.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the rombel that the staff is homeroom teacher of.
     */
    public function rombel()
    {
        return $this->hasMany(Rombel::class, 'homeroom_teacher_id');
    }
}