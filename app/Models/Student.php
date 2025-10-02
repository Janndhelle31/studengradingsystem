<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class Student extends Model
{
    protected $table = 'students';

    protected $fillable = [
        'first_name',
        'user_id',
        'middle_name',
        'last_name',
        'section',
        'program_enrolled',
        'year_level', 
        'student_id',
        'gender',
        'birthplace',
        'mother',
        'father',
        'highschool',
    ];

    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function grades()
{
    return $this->hasMany(StudentSubjectLoad::class, 'student_id');
}
public function studentSubjectLoads()
{
    return $this->hasMany(StudentSubjectLoad::class, 'student_id');
}

}
