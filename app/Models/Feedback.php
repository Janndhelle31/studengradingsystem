<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

        protected $table = 'feedbacks';

   protected $fillable = [
        'name',
        'email',
        'satisfaction',
        'comments',
        'student_id',
    ];

    // Relationship: Feedback belongs to a student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Relationship: Feedback belongs to a subject
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function replies()
{
    return $this->hasMany(FeedbackReply::class, 'feedback_id');
}

}
