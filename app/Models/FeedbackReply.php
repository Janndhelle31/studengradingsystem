<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeedbackReply extends Model
{
    use HasFactory;

    protected $fillable = ['feedback_id', 'reply', 'user_id',];

    public function feedback()
    {
        return $this->belongsTo(Feedback::class, 'feedback_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
