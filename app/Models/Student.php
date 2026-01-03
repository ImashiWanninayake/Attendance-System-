<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'student_id',
        'full_name',
        'dob',
        'phone',
        'course',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courses()
{
    return $this->belongsToMany(\App\Models\Course::class, 'course_student', 'student_id', 'course_id')->withTimestamps();
}

public function requests()
{
    // requests created by this student
    return $this->morphMany(\App\Models\CourseRequest::class, 'requester', 'requester_type', 'requester_id');
}

}

