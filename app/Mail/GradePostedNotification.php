<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GradePostedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $studentName;
    public $mailData;

   // In your GradePostedNotification class
public function __construct($mailData)
{
    $this->mailData = $mailData;
}

public function build()
{
    return $this->subject('Your Grades Update')
        ->view('emails.grades_updated')
        ->with([
            'studentName' => $this->mailData['student_name'],
            'studentId' => $this->mailData['student_id'],
            'subject' => $this->mailData['subject'],
            'grades' => $this->mailData['grades'],
            'body' => $this->mailData['body']
        ]);
}
}
