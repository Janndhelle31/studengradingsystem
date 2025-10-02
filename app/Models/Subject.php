<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = ['course_no', 
    'descriptive_title', 
    'units', 
    'pre_requisite', 
    'acedemic_year', 
    'semester', 
    'year_level',
     'school_year_id'];

     public function studentSubjectLoads()
{
    return $this->hasMany(StudentSubjectLoad::class);
}
public function schoolYear()
{
    return $this->belongsTo(SchoolYear::class, 'school_year_id');
}
}

