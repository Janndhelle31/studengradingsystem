<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolYear extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_year', // e.g., '2023-2024'
        'semester',    // e.g., 1, 2, 3
        'is_current',  // boolean
    ];

    /**
     * Accessor to get the human-readable semester label.
     */
    public function getSemesterLabelAttribute()
    {
        switch ($this->semester) {
            case 1:
                return '1st Semester';
            case 2:
                return '2nd Semester';
            case 3:
                return 'Summer';
            default:
                return 'Semester ' . $this->semester;
        }
    }

    // If you need to access all subject loads for a school year
    public function studentSubjectLoads()
    {
        return $this->hasMany(StudentSubjectLoad::class);
    }
}