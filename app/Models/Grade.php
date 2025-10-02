<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
        'grade',
        'semester',
        'school_year',
    ];

    // Relationship: A grade belongs to a student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Relationship: A grade belongs to a subject
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
