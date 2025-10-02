<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentSubjectLoad extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'user_id', 'subject_id', 'prelim_grade', 'midterm_grade', 'prefinal_grade', 'final_average', 'final_grade', 'school_year_id'];

    // Relationship with Student
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function subject()
{
    return $this->belongsTo(Subject::class, 'subject_id');
}
public function feedbacks()
{
    return $this->hasMany(Feedback::class, 'student_subject_load_id');
}

    public function schoolYear()
    {
        return $this->belongsTo(SchoolYear::class);
    }
    // Relationship with Subject
    // public function subject()
    // {
    //     return $this->belongsTo(Subject::class, 'subject_id');
    // }
}
