<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rombel extends Model
{
    use HasFactory;

    protected $table = 'rombel';

    protected $fillable = [
        'name',
        'level',
        'grade',
        'major',
        'semester',
        'homeroom_teacher_id',
        'academic_year',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the homeroom teacher associated with the rombel.
     */
    public function homeroomTeacher()
    {
        return $this->belongsTo(Staff::class, 'homeroom_teacher_id');
    }

    /**
     * Get the students for the rombel.
     */
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}