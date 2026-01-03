<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CourseRequestStatusChanged extends Notification
{
    use Queueable;

    public $course;
    public $status; // 'approved'|'rejected'
    public $message; // optional admin message

    public function __construct($course, $status, $message = null)
    {
        $this->course = $course;
        $this->status = $status;
        $this->message = $message;
    }

    public function via($notifiable)
    {
        // save to database (in-app). You can add 'mail' later if you want emails.
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'course_id' => $this->course->id,
            'course_title' => $this->course->title,
            'status' => $this->status,
            'message' => $this->message,
        ];
    }
}
